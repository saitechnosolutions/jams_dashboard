<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('tag', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tag')) {
            $query->where('tag', $request->tag);
        }

        $events = $query->latest()->paginate(10)->withQueryString();
        $tags   = Event::whereNotNull('tag')->distinct()->pluck('tag');

        return view('pages.events.index', compact('events', 'tags'));
    }

    public function create()
    {
        return view('pages.events.create');
    }

    public function store(EventRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')
                ->store('events/covers', 'public');
        }

        if ($request->hasFile('event_images')) {
            $data['event_images'] = collect($request->file('event_images'))
                ->map(fn ($file) => $file->store('events/gallery', 'public'))
                ->toArray();
        }

        Event::create($data);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        return view('pages.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('pages.events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $data = $request->validated();

        // Cover image
        if ($request->hasFile('image_path')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }
            $data['image_path'] = $request->file('image_path')
                ->store('events/covers', 'public');
        } else {
            unset($data['image_path']);
        }

        // New gallery images (append to existing)
        if ($request->hasFile('event_images')) {
            $existing = $event->event_images ?? [];
            $new      = collect($request->file('event_images'))
                ->map(fn ($file) => $file->store('events/gallery', 'public'))
                ->toArray();
            $data['event_images'] = array_merge($existing, $new);
        } else {
            unset($data['event_images']);
        }

        $event->update($data);

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);
        }

        if ($event->event_images) {
            Storage::disk('public')->delete($event->event_images);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Delete a single gallery image via AJAX.
     */
    public function deleteGalleryImage(Request $request, Event $event)
    {
        $request->validate(['index' => 'required|integer|min:0']);

        $images = $event->event_images ?? [];
        $index  = $request->index;

        if (!array_key_exists($index, $images)) {
            return response()->json(['error' => 'Image not found.'], 404);
        }

        Storage::disk('public')->delete($images[$index]);
        unset($images[$index]);

        $event->update(['event_images' => array_values($images)]);

        return response()->json(['success' => true]);
    }

    public function getEventDetails()
    {
        $events = Event::get();

        return new EventCollection($events);
    }
}