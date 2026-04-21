<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumniRequest;
use App\Http\Requests\UpdateAlumniRequest;
use App\Http\Resources\AlumniCollection;
use App\Models\Alumni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(): View
    {
        $alumniList = Alumni::orderBy('sort_order')->orderBy('name')->paginate(12);
 
        return view('pages.alumni.index', compact('alumniList'));
    }
 
    public function create(): View
    {
        return view('pages.alumni.create');
    }
 
    public function store(StoreAlumniRequest $request): RedirectResponse
    {
        $data = $request->validated();
 
        // Checkbox sends nothing when unchecked — normalise to boolean
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);
 
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('alumni', 'public');
        }
 
        Alumni::create($data);
 
        return redirect()
            ->route('alumni.index')
            ->with('success', 'Alumni record created successfully.');
    }
 
    public function show(Alumni $alumni): View
    {
       
        return view('pages.alumni.show', compact('alumni'));
    }
 
    public function edit(Alumni $alumni): View
    {
        
        return view('pages.alumni.edit', compact('alumni'));
    }
 
    public function update(UpdateAlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $data = $request->validated();
 
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $request->input('sort_order', 0);
 
        if ($request->hasFile('image')) {
            if ($alumni->image) {
                Storage::disk('public')->delete($alumni->image);
            }
            $data['image'] = $request->file('image')->store('alumni', 'public');
        }
 
        $alumni->update($data);
 
        return redirect()
            ->route('alumni.index')
            ->with('success', 'Alumni record updated successfully.');
    }
 
    public function destroy(Alumni $alumni): RedirectResponse
    {
        if ($alumni->image) {
            Storage::disk('public')->delete($alumni->image);
        }
 
        $alumni->delete();
 
        return redirect()
            ->route('alumni.index')
            ->with('success', 'Alumni record deleted successfully.');
    }

    public function getAlumni()
    {
        $alumnis = Alumni::get();

        return new AlumniCollection($alumnis);
    }
}