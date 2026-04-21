<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Http\Resources\AnnouncementCollection;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
     public function index(): View
    {
        $announcements = Announcement::latest()->paginate(10);

        return view('pages.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('pages.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        Announcement::create($request->validated());

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement): View
    {
        return view('pages.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        return view('pages.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->validated());

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()
            ->route('announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function getAnnouncements()
    {
        $announcements = Announcement::where('status', 'active')->get();

        return new AnnouncementCollection($announcements);
    }
}
