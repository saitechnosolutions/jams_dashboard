<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsRequest;
use App\Http\Resources\NewsCollection;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    // ─── Index ────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = News::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%")
                  ->orWhere('location', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $news = $query->latest('date')->latest()->paginate(10)->withQueryString();

        $categories = News::whereNotNull('category')
                          ->distinct()
                          ->orderBy('category')
                          ->pluck('category');

        $stats = [
            'total'    => News::count(),
            'active'   => News::where('status', 'active')->count(),
            'inactive' => News::where('status', 'inactive')->count(),
        ];

        return view('pages.news.index', compact('news', 'categories', 'stats'));
    }

    // ─── Create ───────────────────────────────────────────────────────────────
    public function create()
    {
        $categories = News::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('pages.news.create', compact('categories'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(NewsRequest $request)
    {
        $data = $request->validated();

        // Featured / cover image
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('news/covers', 'public');
        }

        // Multiple gallery images
        if ($request->hasFile('images')) {
            $data['images'] = collect($request->file('images'))
                ->map(fn ($f) => $f->store('news/images', 'public'))
                ->toArray();
        }

        // Auto-generate slug if left blank
        if (empty($data['slug'])) {
            $data['slug'] = News::uniqueSlug($data['title']);
        }

        News::create($data);

        return redirect()->route('news.index')
            ->with('success', 'News article created successfully.');
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show(News $news)
    {
        return view('pages.news.show', compact('news'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────
    public function edit(News $news)
    {
        $categories = News::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('pages.news.edit', compact('news', 'categories'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────
    public function update(NewsRequest $request, News $news)
    {
        $data = $request->validated();

        // Featured image — replace if new one uploaded
        if ($request->hasFile('featured_image')) {
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')
                ->store('news/covers', 'public');
        } else {
            unset($data['featured_image']);
        }

        // New gallery images — append to existing
        if ($request->hasFile('images')) {
            $existing   = $news->images ?? [];
            $newImages  = collect($request->file('images'))
                ->map(fn ($f) => $f->store('news/images', 'public'))
                ->toArray();
            $data['images'] = array_merge($existing, $newImages);
        } else {
            unset($data['images']);
        }

        // Ensure slug is unique if manually changed
        if (empty($data['slug'])) {
            $data['slug'] = News::uniqueSlug($data['title'], $news->id);
        }

        $news->update($data);

        return redirect()->route('news.index')
            ->with('success', 'News article updated successfully.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────
    public function destroy(News $news)
    {
        // Delete featured image
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        // Delete all gallery images
        if ($news->images) {
            Storage::disk('public')->delete($news->images);
        }

        $news->delete();

        return redirect()->route('news.index')
            ->with('success', 'News article deleted successfully.');
    }

    // ─── Delete Single Gallery Image (AJAX) ───────────────────────────────────
    public function deleteImage(Request $request, News $news)
    {
        $request->validate(['index' => 'required|integer|min:0']);

        $images = $news->images ?? [];
        $index  = $request->index;

        if (!array_key_exists($index, $images)) {
            return response()->json(['error' => 'Image not found.'], 404);
        }

        Storage::disk('public')->delete($images[$index]);
        unset($images[$index]);
        $news->update(['images' => array_values($images)]);

        return response()->json(['success' => true]);
    }

    public function getNewsDetails()
    {
        $news = News::get();

        return new NewsCollection($news);
    }
}