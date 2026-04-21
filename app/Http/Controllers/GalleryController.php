<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Http\Requests\GalleryRequest;
use App\Http\Resources\GalleryCollection;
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

        $galleries = $query->orderBy('sort_order')
                           ->orderByDesc('created_at')
                           ->paginate(12)
                           ->withQueryString();

        $categories = collect([
            'Presea Campus',
            'JAMS Celebration',
            'Dignitaries Visit',
            'Events & Achievements',
            'Trainings',
        ]);

        return view('pages.gallery.index', compact('galleries', 'categories'));
    }

    // ─── Create ───────────────────────────────────────────────────────────────
    public function create()
    {
        $categories = collect([
            'Presea Campus',
            'JAMS Celebration',
            'Dignitaries Visit',
            'Events & Achievements',
            'Trainings',
        ]);

        return view('pages.gallery.create', compact('categories'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(GalleryRequest $request)
    {


        // Step 1: Store the cover image
        $coverPath = $request->file('image_path')->store('gallery', 'public');

        // Step 2: Build extra_photos array BEFORE creating the DB record
        $extraPhotos = [];

        if ($request->category !== 'Presea Campus' && $request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $extraPhotos[] = $photo->store('gallery', 'public');
            }
        }

        // Step 3: Create the gallery record with ALL data in one go
        // (avoids the saveQuietly race condition in the old helper approach)
        Gallery::create([
            'title'             => $request->title,
            'category'          => $request->category,
            'short_description' => $request->short_description,
            'image_path'        => $coverPath,
            'extra_photos'      => !empty($extraPhotos) ? $extraPhotos : null,
            'sort_order'        => $request->input('sort_order', 0),
            'is_active'         => $request->boolean('is_active', true),
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Photo(s) uploaded successfully.');
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show(Gallery $gallery)
    {
        return view('pages.gallery.show', compact('gallery'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────
    public function edit(Gallery $gallery)
    {

        $categories = collect([
            'Presea Campus',
            'JAMS Celebration',
            'Dignitaries Visit',
            'Events & Achievements',
        ]);
        $existingPhotos = $gallery->extra_photos;

        return view('pages.gallery.edit', compact('gallery', 'categories', 'existingPhotos'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────
    public function update(GalleryRequest $request, Gallery $gallery)
    {
        // Step 1: Handle cover image
        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($gallery->image_path);
            $coverPath = $request->file('image_path')->store('gallery', 'public');
        } else {
            $coverPath = $gallery->image_path;
        }

        // Step 2: Append newly uploaded photos to existing ones
        $existingPhotos = $gallery->extra_photos ?? [];

        if ($request->category !== 'Presea Campus' && $request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $existingPhotos[] = $photo->store('gallery', 'public');
            }
        }

        // Step 3: If category changed TO Presea Campus, wipe extra photos
        if ($request->category === 'Presea Campus' && !empty($existingPhotos)) {
            foreach ($existingPhotos as $path) {
                Storage::disk('public')->delete($path);
            }
            $existingPhotos = [];
        }

        // Step 4: Save all in one update call
        $gallery->update([
            'title'             => $request->title,
            'category'          => $request->category,
            'short_description' => $request->short_description,
            'image_path'        => $coverPath,
            'extra_photos'      => !empty($existingPhotos) ? $existingPhotos : null,
            'sort_order'        => $request->input('sort_order', $gallery->sort_order),
            'is_active'         => $request->boolean('is_active', true),
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Photo updated successfully.');
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────
    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image_path);

        if (!empty($gallery->extra_photos)) {
            foreach ($gallery->extra_photos as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Photo deleted successfully.');
    }

    // ─── Delete a single extra photo via AJAX ─────────────────────────────────
    public function destroyPhoto(Gallery $gallery, Request $request)
    {
        $request->validate(['path' => 'required|string']);

        $photos = $gallery->extra_photos ?? [];
        $path   = $request->path;

        if (in_array($path, $photos)) {
            Storage::disk('public')->delete($path);
            $gallery->extra_photos = array_values(array_filter($photos, fn($p) => $p !== $path));
            $gallery->save();
        }

        return response()->json(['success' => true]);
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

    // ─── API resource ─────────────────────────────────────────────────────────
    public function getGalleryDetails()
    {
        $gallery = Gallery::get();
        return new GalleryCollection($gallery);
    }

    public function deletePhoto(Request $request, Gallery $gallery)
{
    $request->validate([
        'index' => 'required|integer|min:0',
    ]);

    $photos = $gallery->photos ?? [];
    $index  = (int) $request->index;

    // Check photo exists at this index
    if (!array_key_exists($index, $photos)) {
        return response()->json([
            'success' => false,
            'message' => 'Photo not found.',
        ], 404);
    }

    // Delete the file from storage
    \Illuminate\Support\Facades\Storage::disk('public')->delete($photos[$index]);

    // Remove from array and re-index
    unset($photos[$index]);
    $photos = array_values($photos);

    // Save back to DB
    $gallery->update(['photos' => $photos]);

    return response()->json([
        'success' => true,
        'message' => 'Photo removed successfully.',
        'remaining' => count($photos),
    ]);
}
}
