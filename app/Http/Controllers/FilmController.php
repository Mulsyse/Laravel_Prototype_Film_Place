<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $films = Film::with('category')->get();
        return view('films.index', compact('films'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('films.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255', 
            'published_date' => 'required|date', 
            'isan' => 'required|string|unique:films,isan|max:255', 
            'description' => 'required|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            Film::create($validated);

            return redirect()->route('films.index')->with('success', 'Film created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create film: ' . $e->getMessage());
            return redirect()->route('films.create')->with('error', 'Failed to create film. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Film $film)
    {
        try {
            return view('films.show', compact('film'));
        } catch (\Exception $e) {
            Log::error('Failed to retrieve film: ' . $e->getMessage());
            return redirect()->route('films.index')->with('error', 'Failed to retrieve film. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Film $film)
    {
        $categories = Category::all();
        return view('films.edit', compact('film', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Film $film)
    {
          $validated = $request->validate([
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'published_date' => 'nullable|date',
            'isan' => 'required|string|unique:films,isan,' . $film->id . '|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                // Delete the old cover image if it exists
                if ($film->cover_image) {
                    Storage::disk('public')->delete($film->cover_image);
                }
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            $film->update($validated); 

            return redirect()->route('films.index')->with('success', 'Film updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update film: ' . $e->getMessage());
            return redirect()->route('films.edit', $film->id)->with('error', 'Failed to update film. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film) 
    {
        try {
            // Delete the cover image if it exists
            if ($film->cover_image) {
                Storage::disk('public')->delete($film->cover_image);
            }

            $film->delete();

            return redirect()->route('films.index')->with('success', 'Film deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete film: ' . $e->getMessage());
            return redirect()->route('films.index')->with('error', 'Failed to delete film. Please try again.');
        }
    }

    public function welcome(Request $request)
    {
        try {
            $search = $request->input('search');
            $films = Film::when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%")
                            ->orWhere('director', 'like', "%{$search}%");
            })->get();

            return view('welcome', compact('films', 'search'));
        } catch (\Exception $e) {
            Log::error('Failed to load welcome page: ' . $e->getMessage());
            return redirect()->route('films.index')->with('error', 'Failed to load films. Please try again.');
        }
    }

    public function showUser($id)
    {
        $film = Film::with('category')->findOrFail($id);
        return view('films.showuser', compact('film'));
    }
}