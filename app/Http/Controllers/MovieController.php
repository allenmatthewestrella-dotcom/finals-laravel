<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Movie;
use App\Models\User;

class MovieController extends Controller
{
    // ── Movie List (per user) ────────────────────
    public function index() {
        $movies = Movie::where('user_id', Auth::id())->get();
        return view('movies.index', compact('movies'));
    }

    // ── Store ────────────────────────────────────
    public function store(Request $request) {
        $request->validate([
            'title'        => 'required',
            'genre'        => 'required',
            'release_year' => 'required|integer',
            'rating'       => 'required|numeric|min:0|max:10',
        ]);

        Movie::create([
            'user_id'      => Auth::id(),
            'title'        => $request->title,
            'genre'        => $request->genre,
            'release_year' => $request->release_year,
            'rating'       => $request->rating,
        ]);

        return back()
            ->with('success', 'Movie added successfully!')
            ->with('toast_type', 'success');
    }

    // ── Update ───────────────────────────────────
    public function update(Request $request, $id) {
        $request->validate([
            'title'        => 'required',
            'genre'        => 'required',
            'release_year' => 'required|integer',
            'rating'       => 'required|numeric|min:0|max:10',
        ]);

        $movie = Movie::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $movie->update($request->only(['title', 'genre', 'release_year', 'rating']));

        return back()
            ->with('success', 'Movie updated successfully!')
            ->with('toast_type', 'info');
    }

    // ── Destroy ──────────────────────────────────
    public function destroy($id) {
        $movie = Movie::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $movie->delete();

        return back()
            ->with('success', 'Movie deleted successfully!')
            ->with('toast_type', 'delete');
    }

    // ── Dashboard ────────────────────────────────
    public function dashboard() {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalMovies = Movie::count();
            $totalUsers  = User::count();

            $genreRaw = Movie::select('genre')
                             ->selectRaw('count(*) as count')
                             ->groupBy('genre')
                             ->get()
                             ->keyBy('genre');
        } else {
            $totalMovies = Movie::where('user_id', $user->id)->count();
            $totalUsers  = null;

            $genreRaw = Movie::where('user_id', $user->id)
                             ->select('genre')
                             ->selectRaw('count(*) as count')
                             ->groupBy('genre')
                             ->get()
                             ->keyBy('genre');
        }

        $genres      = $genreRaw->keys()->toArray();
        $genreCounts = $genreRaw->pluck('count')->toArray();

        return view('dashboard', compact('totalMovies', 'totalUsers', 'genres', 'genreCounts'));
    }
}