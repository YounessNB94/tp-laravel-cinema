<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeanceRequest;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Salle;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SeanceController extends Controller
{
    /** Durée retenue quand le film n'a pas de durée renseignée. */
    private const DUREE_PAR_DEFAUT = 120;

    public function index(): View
    {
        $seances = Seance::with(['film', 'salle', 'ouvreur', 'technicien', 'menage'])
            ->orderBy('debut_seance')
            ->orderBy('id')
            ->get();

        return view('seances.index', compact('seances'));
    }

    public function create(): View
    {
        $films = Film::orderBy('titre')->get(['id_film', 'titre']);
        $salles = Salle::orderBy('numero_salle')->get();
        $postes = Seance::POSTES;
        $employes = Employe::with(['fonction', 'personne'])
            ->get()
            ->filter(fn (Employe $employe) => $employe->personne && $employe->fonction)
            ->sortBy('personne.nom')
            ->groupBy('fonction.nom');

        return view('seances.create', compact('films', 'salles', 'postes', 'employes'));
    }

    public function store(StoreSeanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $film = Film::findOrFail($data['id_film']);

        $debut = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['heure'])->startOfMinute();
        $duree = $film->duree_minutes > 0 ? $film->duree_minutes : self::DUREE_PAR_DEFAUT;

        $data['debut_seance'] = $debut;
        $data['fin_seance'] = $debut->copy()->addMinutes($duree);
        unset($data['date'], $data['heure']);

        Seance::create($data);

        return to_route('seances.index')->with('success', 'La séance a été créée avec succès.');
    }
}
