<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilmRequest;
use App\Models\Distributeur;
use App\Models\Film;
use App\Models\Genre;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(): View
    {
        $films = Film::with(['genre', 'distributeur'])
            ->orderBy('titre')
            ->orderBy('id_film')
            ->paginate(10);

        return view('films.index', compact('films'));
    }

    public function create(): View
    {
        return view('films.create', $this->formOptions());
    }

    public function store(FilmRequest $request): RedirectResponse
    {
        Film::create($request->validated());

        return to_route('films.index')->with('success', 'Le film a été créé avec succès.');
    }

    public function show(string $id): View
    {
        $film = Film::with(['genre', 'distributeur'])->findOrFail($id);

        $seances = $film->seances()->with('salle')->orderBy('debut_seance')->orderBy('id')->get();

        return view('films.show', compact('film', 'seances'));
    }

    public function edit(Film $film): View
    {
        return view('films.edit', ['film' => $film] + $this->formOptions());
    }

    /** @return array{genres: Collection<int, Genre>, distributeurs: Collection<int, Distributeur>} */
    private function formOptions(): array
    {
        return [
            'genres' => Genre::orderBy('nom')->orderBy('id_genre')->get(['id_genre', 'nom']),
            'distributeurs' => Distributeur::orderBy('nom')->orderBy('id_distributeur')->get(['id_distributeur', 'nom']),
        ];
    }

    public function update(FilmRequest $request, Film $film): RedirectResponse
    {
        $film->update($request->validated());

        return to_route('films.index')->with('success', 'Le film a été modifié avec succès.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $message = 'Impossible de supprimer ce film car des séances lui sont encore associées.';

        if ($film->seances()->exists()) {
            return to_route('films.index')->with('error', $message);
        }

        try {
            $film->delete();
        } catch (QueryException $exception) {
            $code = $exception->errorInfo[1] ?? null;
            $sqliteForeignKey = $code === 19 && str_contains($exception->errorInfo[2] ?? '', 'FOREIGN KEY constraint failed');

            if ($code !== 1451 && ! $sqliteForeignKey) {
                throw $exception;
            }

            return to_route('films.index')->with('error', $message);
        }

        return to_route('films.index')->with('success', 'Le film a été supprimé avec succès.');
    }
}
