<?php

namespace App\Http\Controllers;

use App\Models\Film;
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

    public function show(string $id): View
    {
        $film = Film::with(['genre', 'distributeur'])->findOrFail($id);

        return view('films.show', compact('film'));
    }
}
