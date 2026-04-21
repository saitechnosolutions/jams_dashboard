<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudentApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeafarerApplicationController extends Controller
{
    // -------------------------------------------------------
    // Index
    // -------------------------------------------------------
    public function index(Request $request)
    {
        $query = StudentApplication::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('given_name',         'like', "%$s%")
                  ->orWhere('surname',           'like', "%$s%")
                  ->orWhere('first_name',        'like', "%$s%")
                  ->orWhere('email',             'like', "%$s%")
                  ->orWhere('indos_number',      'like', "%$s%")
                  ->orWhere('passport_number',   'like', "%$s%")
                  ->orWhere('application_number','like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        return view('pages.seafarer.index', compact('applications'));
    }

    // -------------------------------------------------------
    // CREATE — make a blank draft then go to Step 1
    // POST /seafarer-applications/create
    // -------------------------------------------------------
    public function create(Request $request)
    {

    $course = Course::find($request->course_id);

    $lastApplication = StudentApplication::orderBy('id', 'desc')->first();

if ($lastApplication && $lastApplication->temp_application_no) {
    // Extract number from APP-1000001
    $lastNumber = (int) str_replace('APP-', '', $lastApplication->temp_application_no);
    $nextNumber = $lastNumber + 1;
} else {
    $nextNumber = 1000000;
}

        $applicationNumber = 'APP-' . $nextNumber;

        $application = StudentApplication::create([
            'temp_application_no' => $applicationNumber,
            'status'             => 'draft',
            'current_step'       => 1,
            'student_id'       => Auth::user()->id,
            'course_id'       => $request->course_id,
            'duration'       => $course->duration
        ]);

        return redirect()->route('seafarer.create.step', [
            'application' => $application->id,
            'step'        => 1,
            'course_id' => $request->course_id
        ]);
    }

    // -------------------------------------------------------
    // SHOW CREATE FORM
    // GET /seafarer/{application}/create/{step}
    // -------------------------------------------------------
    public function showCreate(StudentApplication $application, int $step = 1)
    {
        if ($step < 1 || $step > StudentApplication::TOTAL_STEPS) {
            abort(404);
        }

        return view('pages.seafarer.create', compact('application', 'step'));
    }

    // -------------------------------------------------------
    // SHOW EDIT FORM
    // GET /seafarer/{application}/edit/{step}
    // -------------------------------------------------------
    public function showEdit(StudentApplication $application, int $step = 1)
    {
        if ($step < 1 || $step > StudentApplication::TOTAL_STEPS) {
            abort(404);
        }

        return view('pages.seafarer.edit', compact('application', 'step'));
    }

    // -------------------------------------------------------
    // SAVE STEP — shared by create + edit
    // POST /seafarer/{application}/step/{step}
    // -------------------------------------------------------
    public function saveStep(Request $request, StudentApplication $application, int $step)
    {
        $data = [];

        // --- Capture the status BEFORE we modify it ---
        // This is critical: we need to know if it was a draft BEFORE step 3 changes it to 'submitted'
        $wasSubmitted = in_array($application->status, ['submitted', 'under_review', 'approved', 'rejected']);

        // ---- STEP 1: Personal Details ----
        if ($step === 1) {
            $validated = $request->validate([
                'surname'             => 'required|string|max:100',
                'batch_id'             => 'required',
                'given_name'          => 'required|string|max:100',
                'date_of_birth'       => 'required|date|before:today',
                'email'               => 'required|email|max:150',
                'whatsapp_number'     => 'required|string|max:20',
                'phone_number'        => 'nullable|string|max:20',
                'next_of_kin_name'    => 'nullable|string|max:150',
                'next_of_kin_contact' => 'nullable|string|max:20',
                'present_address'     => 'required|string|max:500',
            ]);

            // Mirror to first_name/last_name for backward compatibility
            $validated['first_name'] = $validated['given_name'];
            $validated['last_name']  = $validated['surname'];
            $validated['batch_id']  = $validated['batch_id'];
            $data = $validated;
        }

        // ---- STEP 2: Document Details ----
        if ($step === 2) {
            $validated = $request->validate([
                'indos_number' => [
    'required',
    'string',
    'max:50',
    'regex:/^[0-9]{2}[A-Z]{2}[0-9]{4}$/',
    'unique:student_applications,indos_number,' . $application->id,
],
                'passport_number' => 'required|string|max:50|unique:student_applications,passport_number,' . $application->id,
                'passport_expiry' => 'required|date|after:' . now()->addMonth()->format('Y-m-d'),
                'cdc_number'      => 'nullable|string|max:50',
                'cdc_expiry'      => 'nullable|date|after:today',
                'bsid_number'     => 'nullable|string|max:50',
            ]);

            $validated['has_indos_number'] = 1;
            $data = $validated;
        }

        // ---- STEP 3: Upload Documents ----
        if ($step === 3) {
            $rules = [
                'doc_passport_photo'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_cdc'             => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_efa'             => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_pst'             => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_fpff'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_bsid'            => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_medical_fitness' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'doc_photo'           => 'required|file|mimes:jpg,jpeg,png|max:1024',
                'doc_sign'            => 'required|file|mimes:jpg,jpeg,png|max:1024',
            ];

            // On edit: keep existing file if no new one uploaded
            foreach (array_keys(StudentApplication::seafarerDocFields()) as $field) {
                if ($application->$field && !$request->hasFile($field)) {
                    $rules[$field] = 'nullable';
                }
            }

            $request->validate($rules);

            foreach (array_keys(StudentApplication::seafarerDocFields()) as $field) {
                if ($request->hasFile($field)) {
                    if ($application->$field) {
                        Storage::disk('public')->delete($application->$field);
                    }
                    $data[$field] = $request->file($field)->store('applications/docs', 'public');
                }
            }

            $data['status']              = 'submitted';
            // $data['student_declaration'] = 1;
        }

        if ($step === 4) {

            $data['terms_and_confitions']  = $request->boolean('terms_and_confitions');
            $data['privacy_policy']  = $request->boolean('privacy_policy');
            $data['return_policy']  = $request->boolean('return_policy');
            $data['rules_and_regulations']  = $request->boolean('rules_and_regulations');

        }

        // Advance the step tracker
        $data['current_step'] = max($application->current_step ?? 1, $step + 1);

        // Save to database
        $application->update($data);

        // ---- If this was the final step, go to show page ----
        if ($step === StudentApplication::TOTAL_STEPS) {
            return redirect()
                ->route('seafarer.show', $application)
                ->with('success', 'Application submitted successfully! Reference: ' . $application->application_number);
        }

        // ---- Redirect to correct next step URL ----
        $nextStep = $step + 1;

        // Was it already submitted/approved before this save? → keep in edit flow
        if ($wasSubmitted) {
            return redirect()
                ->route('seafarer.edit.step', ['application' => $application->id, 'step' => $nextStep])
                ->with('success', 'Step ' . $step . ' updated successfully.');
        }

        // Still a draft → stay in create flow
        return redirect()
            ->route('seafarer.create.step', ['application' => $application->id, 'step' => $nextStep])
            ->with('success', 'Step ' . $step . ' saved. Continue below.');
    }

    // -------------------------------------------------------
    // SHOW — detail view
    // -------------------------------------------------------
    public function show(StudentApplication $application)
    {
        return view('pages.seafarer.show', compact('application'));
    }

    // -------------------------------------------------------
    // DESTROY
    // -------------------------------------------------------
    public function destroy(StudentApplication $application)
    {
        foreach (array_keys(StudentApplication::seafarerDocFields()) as $field) {
            if ($application->$field) {
                Storage::disk('public')->delete($application->$field);
            }
        }
        $application->delete();

        return redirect()->route('seafarer.index')->with('success', 'Application deleted.');
    }

    // -------------------------------------------------------
    // UPDATE STATUS (admin)
    // -------------------------------------------------------
   public function updateStatus(Request $request, StudentApplication $application)
    {
        $request->validate([
            'status' => 'required|in:draft,submitted,under_review,approved,rejected',
        ]);

        if ($request->status === 'approved' && empty($application->application_number)) {

            $course = Course::find($application->course_id);

            if (!$course || !$course->course_code) {
                throw new \Exception("Course code is required");
            }

            $courseCode = $course->course_code;

            $lastApplication = StudentApplication::where('course_id', $application->course_id)
                ->whereNotNull('application_number')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastApplication) {
                $parts = explode('-', $lastApplication->application_number);
                $lastNumber = isset($parts[2]) ? (int)$parts[2] : 0;
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 100;
            }

            $application->application_number = $courseCode . '-' . date("Y") . '-' . $nextNumber;
        }

        $application->status = $request->status;
        $application->save();

        return back()->with('success', 'Status updated to ' . ucwords(str_replace('_', ' ', $request->status)));
    }
}
