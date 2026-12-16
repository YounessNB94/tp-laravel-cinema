<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenreRequest;
use App\Models\Genre;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(): View
    {
        $genres = Genre::withCount('films')
            ->orderBy('nom')
            ->orderBy('id_genre')
            ->paginate(10);

        return view('genres.index', compact('genres'));
    }

    public function create(): View
    {
        return view('genres.create');
    }

    public function store(GenreRequest $request): RedirectResponse
    {
        Genre::create($request->validated());

        return to_route('genres.index')->with('success', 'Le genre a été créé avec succès.');
    }

    public function show(string $id): View
    {
        $genre = Genre::findOrFail($id);
        $films = $genre->films()
            ->with(['genre', 'distributeur'])
            ->orderBy('titre')
            ->orderBy('id_film')
            ->paginate(10);

        return view('genres.show', compact('genre', 'films'));
    }

    public function edit(Genre $genre): View
    {
        return view('genres.edit', compact('genre'));
    }

    public function update(GenreRequest $request, Genre $genre): RedirectResponse
    {
        $genre->update($request->validated());

        return to_route('genres.index')->with('success', 'Le genre a été modifié avec succès.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $message = 'Impossible de supprimer ce genre car des films lui sont encore associés.';

        if ($genre->films()->exists()) {
            return to_route('genres.index')->with('error', $message);
        }

        try {
            $genre->delete();
        } catch (QueryException $exception) {
            $code = $exception->errorInfo[1] ?? null;
            $sqliteForeignKey = $code === 19 && str_contains($exception->errorInfo[2] ?? '', 'FOREIGN KEY constraint failed');

            if ($code !== 1451 && ! $sqliteForeignKey) {
                throw $exception;
            }

            return to_route('genres.index')->with('error', $message);
        }

        return to_route('genres.index')->with('success', 'Le genre a été supprimé avec succès.');
    }
}
