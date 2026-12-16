<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeanceRequest;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Salle;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeanceController extends Controller
{
    private const DUREE_PAR_DEFAUT = 120;

    private const RELATIONS = ['film', 'salle', 'ouvreur', 'technicien', 'menage'];

    public function index(): View
    {
        $seances = Seance::with(self::RELATIONS)
            ->orderBy('debut_seance')
            ->orderBy('id')
            ->get();

        return view('seances.index', compact('seances'));
    }

    public function create(): View
    {
        return view('seances.create', $this->formOptions());
    }

    public function store(StoreSeanceRequest $request): RedirectResponse
    {
        Seance::create($this->seanceData($request));

        return to_route('seances.index')->with('success', 'La séance a été créée avec succès.');
    }

    public function show(Seance $seance): View
    {
        $seance->load(self::RELATIONS);

        return view('seances.show', compact('seance'));
    }

    public function edit(Seance $seance): View
    {
        return view('seances.edit', ['seance' => $seance] + $this->formOptions());
    }

    public function update(StoreSeanceRequest $request, Seance $seance): RedirectResponse
    {
        $seance->update($this->seanceData($request));

        return to_route('seances.index')->with('success', 'La séance a été modifiée avec succès.');
    }

    public function destroy(Seance $seance): RedirectResponse
    {
        if (DB::table('historique_membre')->where('id_seance', $seance->getKey())->exists()) {
            return to_route('seances.index')->with('error', 'Impossible de supprimer cette séance liée à un historique de membre.');
        }

        $seance->delete();

        return to_route('seances.index')->with('success', 'La séance a été supprimée avec succès.');
    }

    /**
     * @return array{films: Collection<int, Film>, salles: Collection<int, Salle>, postes: array<string, array{string, string}>, employes: SupportCollection<string, Collection<int, Employe>>}
     */
    private function formOptions(): array
    {
        $films = Film::orderBy('titre')->get(['id_film', 'titre']);
        $salles = Salle::orderBy('numero_salle')->get();
        $postes = Seance::POSTES;
        $employes = Employe::with(['fonction', 'personne'])
            ->get()
            ->filter(fn (Employe $employe) => $employe->personne && $employe->fonction)
            ->sortBy('personne.nom')
            ->groupBy('fonction.nom');

        return compact('films', 'salles', 'postes', 'employes');
    }

    /** @return array<string, int|string|Carbon> */
    private function seanceData(StoreSeanceRequest $request): array
    {
        $data = $request->validated();
        $film = Film::findOrFail($data['id_film']);

        $debut = Carbon::createFromFormat('Y-m-d H:i', $data['date'].' '.$data['heure'])->startOfMinute();
        $duree = $film->duree_minutes > 0 ? $film->duree_minutes : self::DUREE_PAR_DEFAUT;

        $data['debut_seance'] = $debut;
        $data['fin_seance'] = $debut->copy()->addMinutes($duree);
        unset($data['date'], $data['heure']);

        return $data;
    }
}
