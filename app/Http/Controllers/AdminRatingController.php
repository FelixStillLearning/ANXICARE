<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Konsultasi;
use App\Http\Requests\RatingRequest;
use Illuminate\Http\Request;

class AdminRatingController extends Controller
{
    public function index()
    {
        $ratings = Rating::with('konsultasi')->get();
        return view('admin.ratings.index', compact('ratings'));
    }

    public function create()
    {
        $konsultasis = Konsultasi::all();
        return view('admin.ratings.create', compact('konsultasis'));
    }

    public function store(RatingRequest $request)
    {
        $validated = $request->validated();
        Rating::create($validated);

        return redirect()->route('admin.ratings.index')
            ->with('success', 'Rating created successfully.');
    }

    public function edit(Rating $rating)
    {
        $konsultasis = Konsultasi::all();
        return view('admin.ratings.edit', compact('rating', 'konsultasis'));
    }

    public function update(RatingRequest $request, Rating $rating)
    {
        $validated = $request->validated();
        try {
            $rating->update($validated);
            return redirect()->route('admin.ratings.index')
                ->with('success', 'Rating updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Error updating rating: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengupdate rating');
        }
    }

    public function destroy(Rating $rating)
    {
        try {
            $rating->delete();
            return redirect()->route('admin.ratings.index')
                ->with('success', 'Rating deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Error deleting rating: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus rating');
        }
    }
}
