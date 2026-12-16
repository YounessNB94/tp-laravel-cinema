<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSeanceRequest;
use App\Models\Employe;
use App\Models\Film;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\View\View;

class SeanceController extends Controller
{
    private const RELATIONS = [
        'film',
        'projectionniste.personne',
        'projectionniste.fonction',
        'caissier.personne',
        'caissier.fonction',
        'controleur.personne',
        'controleur.fonction',
    ];

    public function index(): View
    {
        $seances = Seance::with(self::RELATIONS)
            ->orderBy('date_heure')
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
        $seance->delete();

        return to_route('seances.index')->with('success', 'La séance a été supprimée avec succès.');
    }

    /**
     * @return array{films: Collection<int, Film>, postes: array<string, string>, employes: SupportCollection<string, Collection<int, Employe>>}
     */
    private function formOptions(): array
    {
        $films = Film::orderBy('titre')->get(['id', 'titre']);
        $postes = Seance::POSTES;
        $employes = Employe::with(['fonction', 'personne'])
            ->get()
            ->sortBy('personne.nom')
            ->groupBy('fonction.nom');

        return compact('films', 'postes', 'employes');
    }

    /** @return array<string, int|string> */
    private function seanceData(StoreSeanceRequest $request): array
    {
        $data = $request->validated();
        $data['date_heure'] = $data['date'].' '.$data['heure'].':00';
        unset($data['date'], $data['heure']);

        return $data;
    }
}
