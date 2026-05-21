<?php

namespace App\Http\Controllers;

use App\Models\Watch;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Watch::query();

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'name_asc'   => $query->orderBy('name', 'asc'),
                default      => $query->orderBy('created_at', 'desc'),
            };
        }

        $watches = $query->paginate(12)->withQueryString();
        $brands  = Watch::select('brand')->distinct()->orderBy('brand')->pluck('brand');

        return view('home', compact('watches', 'brands'));
    }

    public function show($id)
    {
        $watch = Watch::with(['reviews.user'])
            ->withCount('reviews')
            ->findOrFail($id);

        $averageRating = round($watch->reviews->avg('rating') ?? 0, 1);
        $userReview = null;

        if (auth()->check()) {
            $userReview = $watch->reviews->firstWhere('user_id', auth()->id());
        }

        $related = Watch::where('brand', $watch->brand)
            ->where('id', '!=', $watch->id)
            ->take(4)
            ->get();

        return view('watches.show', compact('watch', 'related', 'averageRating', 'userReview'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
