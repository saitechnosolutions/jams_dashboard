<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Http\Resources\CourseCategoryCollection;
use App\Http\Resources\CourseCollection;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    // ── Index ───────────────────────────────────────────────────────────────
    public function index(Request $request): View
    {
        $courses = Course::withCount(['batches', 'eligibilities', 'fees', 'studyAreas', 'laboratories', 'documents', 'rulesAndRegulations'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);

        return view('pages.courses.index', compact('courses'));
    }

    // ── Create ──────────────────────────────────────────────────────────────
    public function create(): View
    {
        return view('pages.courses.create');
    }

    // ── Store ───────────────────────────────────────────────────────────────
    public function store(CourseRequest $request): RedirectResponse
    {

        $data = $request->validated();

        // Handle E-Brochure upload
        if ($request->hasFile('ebrochure')) {
            $data['ebrochure_path'] = $request->file('ebrochure')
                ->store('courses/ebrochures', 'public');
        }

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')
                ->store('courses/images', 'public');
        }

        $data['slug'] = Str::slug($data['name']);

        $course = Course::create($data);

        $this->syncRelations($course, $data);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course created successfully.');
    }

    // ── Show ─────────────────────────────────────────────────────────────────
    public function show(Course $course): View
    {
        $course->load([
            'batches',
            'eligibilities',
            'fees',
            'studyAreas',
            'laboratories',
            'documents',
        ]);

        return view('pages.courses.show', compact('course'));
    }

    // ── Edit ─────────────────────────────────────────────────────────────────
    public function edit(Course $course): View
    {
        $course->load([
            'batches',
            'eligibilities',
            'fees',
            'studyAreas',
            'laboratories',
            'documents',
            'rulesAndRegulations'
        ]);

        return view('pages.courses.edit', compact('course'));
    }

    // ── Update ───────────────────────────────────────────────────────────────
    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        // Handle E-Brochure replacement
        if ($request->hasFile('ebrochure')) {
            // Delete old file if exists
            if ($course->ebrochure_path) {
                Storage::disk('public')->delete($course->ebrochure_path);
            }
            $data['ebrochure_path'] = $request->file('ebrochure')
                ->store('courses/ebrochures', 'public');
        }

        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')
                ->store('courses/images', 'public');
        }

        $course->update($data);

        $this->syncRelations($course, $data);

        return redirect()
        ->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // ── Destroy ──────────────────────────────────────────────────────────────
    public function destroy(Course $course): RedirectResponse
    {
        // Delete brochure file from storage
        if ($course->ebrochure_path) {
            Storage::disk('public')->delete($course->ebrochure_path);
        }

        $course->delete(); // Soft delete

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // ── Remove E-Brochure ────────────────────────────────────────────────────
    public function removeEbrochure(Course $course): RedirectResponse
    {
        if ($course->ebrochure_path) {
            Storage::disk('public')->delete($course->ebrochure_path);
            $course->update(['ebrochure_path' => null]);
        }

        return back()->with('success', 'E-Brochure removed.');
    }

    // ── Private: Sync all child relations ────────────────────────────────────
    private function syncRelations(Course $course, array $data): void
    {

        // Next Batch
        if (isset($data['batches'])) {
            $course->batches()->delete();
            foreach ($data['batches'] as $batch) {
                $course->batches()->create($batch);
            }
        }

         if (isset($data['rules'])) {
            $course->rulesAndRegulations()->delete();
            foreach ($data['rules'] as $rules) {
                $course->rulesAndRegulations()->create($rules);
            }
        }

        // Eligibility
        if (isset($data['eligibilities'])) {
            $course->eligibilities()->delete();
            foreach ($data['eligibilities'] as $item) {
                $course->eligibilities()->create($item);
            }
        }

        // Fees
        if (isset($data['fees'])) {
            $course->fees()->delete();
            foreach ($data['fees'] as $fee) {
                $course->fees()->create($fee);
            }
        }

        // Area of Study
        if (isset($data['study_areas'])) {
            $course->studyAreas()->delete();
            foreach ($data['study_areas'] as $area) {
                $course->studyAreas()->create($area);
            }
        }

        // Laboratories
        if (isset($data['laboratories'])) {
            $course->laboratories()->delete();
            foreach ($data['laboratories'] as $lab) {
                $course->laboratories()->create($lab);
            }
        }

        // Documents Needed
        if (isset($data['documents'])) {
            $course->documents()->delete();
            foreach ($data['documents'] as $doc) {
                $course->documents()->create($doc);
            }
        }
    }

    public function getCourseDetails()
    {

        $courseCategory = CourseCategory::with(['course', 'course.batches', 'course.eligibilities', 'course.fees', 'course.studyAreas', 'course.laboratories', 'course.documents', 'course.rulesAndRegulations'])->get();


        // $courses = Course::with(['batches', 'eligibilities', 'fees', 'studyAreas', 'laboratories', 'documents'])->get();

        $courseResponse = new CourseCategoryCollection($courseCategory);

        return $courseResponse;
    }


}
