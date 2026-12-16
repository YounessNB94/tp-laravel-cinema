<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\View\View;

class GenreController extends Controller
{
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
}
