<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Mail\PaymentReceivedMail;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\StudentApplication;
use App\Models\StudentPaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // Document field names for upload handling
    private const DOC_FIELDS = [
        'doc_passport_photo',
        'doc_tenth_marksheet',
        'doc_twelfth_marksheet',
        'doc_degree_certificate',
        'doc_tc_migration',
        'doc_community_certificate',
        'doc_birth_certificate',
        'doc_medical_fitness',
    ];

    // ─── Index ────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = StudentApplication::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('application_number', 'like', "%{$s}%")
                  ->orWhere('phone_number', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'       => StudentApplication::count(),
            'submitted'   => StudentApplication::where('status', 'submitted')->count(),
            'approved'    => StudentApplication::where('status', 'approved')->count(),
            'under_review'=> StudentApplication::where('status', 'under_review')->count(),
            'rejected'    => StudentApplication::where('status', 'rejected')->count(),
        ];

        return view('applications.index', compact('applications', 'stats'));
    }

    // ─── Create / Multi-step form ─────────────────────────────────────────────
    public function create()
    {
        $courses = Course::all();   // adjust if needed
        // $batches = Batch::all();
        return view('applications.create', compact('courses'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        // Validate the currently submitted step
        $step = (int) $request->input('current_step', 1);

        $formRequest = new ApplicationRequest();
        $formRequest->setContainer(app())->setRedirector(app('redirect'));
        $formRequest->initialize(
            $request->query->all(),
            $request->request->all(),
            [], [], $request->files->all(), $request->server->all()
        );

        $validated = $this->validateStep($request, $step);

        // Handle file uploads
        $data = array_merge($request->except(array_merge(['_token', '_method', 'current_step'], self::DOC_FIELDS)), $validated);

        foreach (self::DOC_FIELDS as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('applications/docs', 'public');
            }
        }

        // Convert checkboxes to boolean
        $data['is_indian_citizen'] = $request->boolean('is_indian_citizen');
        $data['has_indos_number']  = $request->boolean('has_indos_number');
        $data['has_passed_12th']   = $request->boolean('has_passed_12th');
        $data['student_declaration'] = $request->boolean('student_declaration');
        $data['parent_declaration']  = $request->boolean('parent_declaration');

        $data['status'] = ($step >= 7) ? 'submitted' : 'draft';

        $application = StudentApplication::create($data);

        if ($step >= 7) {
            return redirect()->route('applications.show', $application)
                ->with('success', "Application submitted successfully! Your application number is {$application->application_number}");
        }

        return redirect()->route('applications.edit', [$application, 'step' => $step + 1])
            ->with('success', "Step {$step} saved. Please continue.");
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show(StudentApplication $application)
    {
        return view('applications.show', compact('application'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────
    public function edit(StudentApplication $application, Request $request)
    {
        $step    = (int) $request->query('step', 1);
        $courses = \App\Models\Course::all();
        // $batches = \App\Models\Batch::all();

        return view('applications.edit', compact('application', 'step', 'courses'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────
    public function update(Request $request, StudentApplication $application)
    {
        $step = (int) $request->input('current_step', 1);

        $validated = $this->validateStep($request, $step);

        $data = array_merge($request->except(array_merge(['_token', '_method', 'current_step'], self::DOC_FIELDS)), $validated);

        // Handle file uploads (delete old → store new)
        foreach (self::DOC_FIELDS as $field) {
            if ($request->hasFile($field)) {
                if ($application->{$field}) {
                    Storage::disk('public')->delete($application->{$field});
                }
                $data[$field] = $request->file($field)->store('applications/docs', 'public');
            } else {
                unset($data[$field]);
            }
        }

        // Booleans
        if ($request->has('is_indian_citizen'))  $data['is_indian_citizen']  = $request->boolean('is_indian_citizen');
        if ($request->has('has_indos_number'))   $data['has_indos_number']   = $request->boolean('has_indos_number');
        if ($request->has('has_passed_12th'))    $data['has_passed_12th']    = $request->boolean('has_passed_12th');
        if ($request->has('student_declaration'))$data['student_declaration']= $request->boolean('student_declaration');
        if ($request->has('parent_declaration')) $data['parent_declaration'] = $request->boolean('parent_declaration');

        // Auto-submit on final step
        if ($step >= 7 && $application->status === 'draft') {
            $data['status'] = 'submitted';
        }

        $application->update($data);

        if ($step >= 7) {
            return redirect()->route('applications.show', $application)
                ->with('success', 'Application submitted successfully!');
        }

        return redirect()->route('applications.edit', [$application, 'step' => $step + 1])
            ->with('success', "Step {$step} saved.");
    }

    // ─── Destroy ──────────────────────────────────────────────────────────────
    public function destroy(StudentApplication $application)
    {
        // Delete uploaded files
        foreach (self::DOC_FIELDS as $field) {
            if ($application->{$field}) {
                Storage::disk('public')->delete($application->{$field});
            }
        }

        $application->delete();

        return redirect()->route('applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    // ─── Update Status (Admin action) ─────────────────────────────────────────
    public function updateStatus(Request $request, StudentApplication $application)
    {
        $request->validate([
            'status' => 'required|in:draft,submitted,under_review,approved,rejected',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', "Application status updated to '{$request->status}'.");
    }

    // ─── Step Validation Helper ───────────────────────────────────────────────
    private function validateStep(Request $request, int $step): array
    {
        $rules = match ($step) {
            1 => [
                'course_id'      => 'required|integer',
                'batch_id'       => 'required|integer',
                'admission_fees' => 'required|numeric|min:0',
                'duration'       => 'required|string|max:100',
            ],
            2 => [
                'first_name'      => 'required|string|max:100',
                'last_name'       => 'required|string|max:100',
                'date_of_birth'   => 'required|date|before:today',
                'gender'          => 'required|in:male,female,other',
                'region'          => 'nullable|string|max:100',
                'place_of_birth'  => 'nullable|string|max:100',
                'community'       => 'nullable|string|max:100',
                'caste'           => 'nullable|string|max:100',
                'whatsapp_number' => 'required|string|max:15',
                'phone_number'    => 'nullable|string|max:15',
                'email'           => 'required|email|max:180',
                'is_indian_citizen'  => 'required',
                'aadhar_number'   => 'nullable|string|max:12',
                'passport_number' => 'nullable|string|max:20',
                'has_indos_number'=> 'required',
            ],
            3 => [
                'father_first_name' => 'required|string|max:100',
                'father_mobile'     => 'required|string|max:15',
                'mother_name'       => 'nullable|string|max:100',
                'mother_mobile'     => 'nullable|string|max:15',
                'annual_income'     => 'nullable|numeric|min:0',
                'present_address'   => 'required|string|max:500',
                'referred_through'  => 'nullable|string|max:200',
            ],
            4 => [
                'tenth_school_name'     => 'required|string|max:200',
                'tenth_board'           => 'required|string|max:100',
                'tenth_year_of_passing' => 'required|digits:4|integer|min:1990|max:' . date('Y'),
                'tenth_total_mark'      => 'required|numeric|min:0',
                'tenth_obtained_mark'   => 'required|numeric|min:0',
                'tenth_percentage'      => 'required|numeric|min:0|max:100',
                'tenth_english_total'   => 'required|numeric|min:0',
                'tenth_english_obtained'=> 'required|numeric|min:0',
                'tenth_english_percentage' => 'required|numeric|min:0|max:100',
                'has_passed_12th'       => 'required',
            ],
            5 => [
                'diploma_qualification'   => 'nullable|string|max:100',
                'diploma_institution'     => 'nullable|string|max:200',
                'diploma_board'           => 'nullable|string|max:100',
                'diploma_year_of_passing' => 'nullable|digits:4|integer|min:1990|max:' . date('Y'),
                'diploma_percentage'      => 'nullable|numeric|min:0|max:100',
                'college_qualification'   => 'nullable|string|max:100',
                'college_institution'     => 'nullable|string|max:200',
                'college_course_name'     => 'nullable|string|max:200',
            ],
            6 => [
                'doc_passport_photo'  => 'required|file|mimes:jpeg,jpg,png|max:2048',
                'doc_tenth_marksheet' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
            ],
            7 => [
                'student_declaration' => 'required|accepted',
                'parent_declaration'  => 'required|accepted',
            ],
            default => [],
        };

        return $request->validate($rules);
    }

    public function studentCourses()
    {

        $courseCategory = CourseCategory::with('course')->get();
        // $courses = Course::get();

        return view('pages.courses.student-courses', compact('courseCategory'));
    }

     public function storePayment(Request $request)
{
    $filePath = null;

    if ($request->hasFile('document_attachment')) {
        $file = $request->file('document_attachment');
        $filename = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('payment_documents', $filename, 'public');
    }

    $getStudentId = StudentApplication::where('id', $request->application_id)->first();

    $payment = new StudentPaymentHistory();
    $payment->payment_date = $request->payment_date;
    $payment->student_application_id = $request->application_id;
    $payment->paid_amount = $request->paid_amount;
    $payment->paid_date = date("Y-m-d");
    $payment->document_path = $filePath;
    $payment->added_by = Auth::user()->id;
    $payment->student_id = $getStudentId->student_id;
    $payment->save();

    // ✅ Generate BILL-DD-MM-00001
    $billNo = 'BILL-' . date('d-m') . '-' . str_pad($payment->id, 5, '0', STR_PAD_LEFT);

    $payment->bill_no = $billNo;
    $payment->save();

    // 🔥 Get Application
    $application = StudentApplication::find($request->application_id);

    // 📧 Send Mail
    if ($application && $application->email) {
        Mail::to($application->email)
            ->send(new PaymentReceivedMail($payment, $application));
    }

    return redirect('application/'.$request->application_id)
        ->with('success', 'Payment Saved Successfully & Mail Sent');
}
}