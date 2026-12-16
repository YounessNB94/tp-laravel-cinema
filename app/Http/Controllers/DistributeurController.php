<?php

namespace App\Http\Controllers;

use App\Models\Distributeur;
use Illuminate\View\View;

class DistributeurController extends Controller
{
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
}
