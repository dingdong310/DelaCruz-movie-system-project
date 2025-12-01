<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('genre')->latest()->get();
        $genres = Genre::all();
        $totalMovies = Movie::count();
        $totalGenres = Genre::count();
        $averageRating = Movie::avg('rating');

        return view('dashboard', compact('movies', 'genres', 'totalMovies', 'totalGenres', 'averageRating'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'director' => 'required|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:10',
            'genre_id' => 'nullable|exists:genres,id'
        ]);

        Movie::create($validated);

        return redirect()->back()->with('success', 'Movie added successfully!');
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'director' => 'required|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:10',
            'genre_id' => 'nullable|exists:genres,id'
        ]);

        $movie->update($validated);

        return redirect()->back()->with('success', 'Movie updated successfully!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->back()->with('success', 'Movie deleted successfully!');
    }
}