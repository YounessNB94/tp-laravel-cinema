<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeanceRequest;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Seance;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeanceController extends Controller
{
    public function index(): View
    {
        $seances = Seance::with([
            'film',
            'projectionniste.personne',
            'projectionniste.fonction',
            'caissier.personne',
            'caissier.fonction',
            'controleur.personne',
            'controleur.fonction',
        ])->orderBy('date_heure')->orderBy('id')->get();

        return view('seances.index', compact('seances'));
    }

    public function create(): View
    {
        $films = Film::orderBy('titre')->get(['id', 'titre']);
        $postes = Seance::POSTES;
        $employes = Employe::with(['fonction', 'personne'])
            ->get()
            ->sortBy('personne.nom')
            ->groupBy('fonction.nom');

        return view('seances.create', compact('films', 'postes', 'employes'));
    }

    public function store(StoreSeanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['date_heure'] = $data['date'].' '.$data['heure'].':00';
        unset($data['date'], $data['heure']);

        Seance::create($data);

        return to_route('seances.index')->with('success', 'La séance a été créée avec succès.');
    }
}
