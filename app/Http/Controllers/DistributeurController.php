<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistributeurRequest;
use App\Models\Distributeur;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DistributeurController extends Controller
{
    public function index(): View
    {
        $distributeurs = Distributeur::withCount('films')
            ->orderBy('nom')
            ->orderBy('id_distributeur')
            ->paginate(10);

        return view('distributeurs.index', compact('distributeurs'));
    }

    public function create(): View
    {
        return view('distributeurs.create');
    }

    public function store(DistributeurRequest $request): RedirectResponse
    {
        Distributeur::create($request->validated());

        return to_route('distributeurs.index')->with('success', 'Le distributeur a été créé avec succès.');
    }

    public function show(string $id): View
    {
        $distributeur = Distributeur::findOrFail($id);
        $films = $distributeur->films()
            ->with(['genre', 'distributeur'])
            ->orderBy('titre')
            ->orderBy('id_film')
            ->paginate(10);

        return view('distributeurs.show', compact('distributeur', 'films'));
    }

    public function edit(Distributeur $distributeur): View
    {
        return view('distributeurs.edit', compact('distributeur'));
    }

    public function update(DistributeurRequest $request, Distributeur $distributeur): RedirectResponse
    {
        $distributeur->update($request->validated());

        return to_route('distributeurs.index')->with('success', 'Le distributeur a été modifié avec succès.');
    }

    public function destroy(Distributeur $distributeur): RedirectResponse
    {
        $message = 'Impossible de supprimer ce distributeur car des films lui sont encore associés.';

        if ($distributeur->films()->exists()) {
            return to_route('distributeurs.index')->with('error', $message);
        }

        try {
            $distributeur->delete();
        } catch (QueryException $exception) {
            $code = $exception->errorInfo[1] ?? null;
            $sqliteForeignKey = $code === 19 && str_contains($exception->errorInfo[2] ?? '', 'FOREIGN KEY constraint failed');

            if ($code !== 1451 && ! $sqliteForeignKey) {
                throw $exception;
            }

            return to_route('distributeurs.index')->with('error', $message);
        }

        return to_route('distributeurs.index')->with('success', 'Le distributeur a été supprimé avec succès.');
    }
}
