<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Http\Requests\GalleryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // ─── Index ────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Gallery::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $galleries  = $query->orderBy('sort_order')->orderByDesc('created_at')->paginate(12)->withQueryString();

        // Distinct categories for filter dropdown
        $categories = Gallery::whereNotNull('category')
                              ->distinct()
                              ->orderBy('category')
                              ->pluck('category');

        return view('pages.gallery.index', compact('galleries', 'categories'));
    }

    // ─── Create ───────────────────────────────────────────────────────────────
    public function create()
    {
        $categories = Gallery::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('pages.gallery.create', compact('categories'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(GalleryRequest $request)
    {
        $data = $request->validated();

        $data['image_path'] = $request->file('image_path')->store('gallery', 'public');
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->input('sort_order', 0);

        Gallery::create($data);

        return redirect()->route('gallery.index')
            ->with('success', 'Photo uploaded successfully.');
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show(Gallery $gallery)
    {
        return view('pages.gallery.show', compact('gallery'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────
    public function edit(Gallery $gallery)
    {
        $categories = Gallery::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('pages.gallery.edit', compact('gallery', 'categories'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────
    public function update(GalleryRequest $request, Gallery $gallery)
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($gallery->image_path);
            $data['image_path'] = $request->file('image_path')->store('gallery', 'public');
        } else {
            unset($data['image_path']);
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->input('sort_order', $gallery->sort_order);

        $gallery->update($data);

        return redirect()->route('gallery.index')
            ->with('success', 'Photo updated successfully.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────
    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Photo deleted successfully.');
    }

    // ─── Toggle Active (AJAX) ─────────────────────────────────────────────────
    public function toggleActive(Gallery $gallery)
    {
        $gallery->update(['is_active' => !$gallery->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $gallery->is_active,
        ]);
    }
}