<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Mail\ApplicationStatusMail;
use App\Models\Batch;
use App\Models\Course;
use App\Models\StudentApplication;
use App\Models\StudentPaymentHistory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StudentApplicationController extends Controller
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
        'doc_passport',
        'doc_signature',
        'doc_imect_rank_card',
        'doc_degree_overall_marksheet_and_certificate',
        'doc_iti_overall_marksheet_and_certificate'
    ];

    // ─── Index ────────────────────────────────────────────────────────────────

    public function index(Request $request)
{
    $query = StudentApplication::with('batch');

    // ✅ Role-based filter
    if (Auth::user()->hasRole('agent')) {
        $query->where('agent_id', Auth::id());
    }

    // 🔍 Search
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

    // 📌 Status Filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // 🎓 Course Filter
    if ($request->filled('course_id')) {
        $query->where('course_id', $request->course_id);
    }

    // 🧑‍🏫 Batch Filter
    if ($request->filled('batch_id')) {
        $query->where('batch_id', $request->batch_id);
    }

    // 📅 Date Filters
    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('created_at', [
            $request->date_from,
            $request->date_to
        ]);
    } elseif ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    } elseif ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // 📄 Pagination
    $applications = $query->latest()->paginate(15)->withQueryString();

    // 📚 Dropdown Data
    $courses = Course::get();
    $batches = Batch::where('status', 'pending')->get();

    // 📊 Stats
    $statsQuery = StudentApplication::query();

    if (Auth::user()->hasRole('agent')) {
        $statsQuery->where('agent_id', Auth::id());
    }

    $stats = [
        'total'        => (clone $statsQuery)->count(),
        'submitted'    => (clone $statsQuery)->where('status', 'submitted')->count(),
        'draft'        => (clone $statsQuery)->where('status', 'draft')->count(),
        'approved'     => (clone $statsQuery)->where('status', 'approved')->count(),
        'under_review' => (clone $statsQuery)->where('status', 'under_review')->count(),
        'rejected'     => (clone $statsQuery)->where('status', 'rejected')->count(),
    ];

    return view('pages.applications.index', compact('applications', 'stats', 'courses', 'batches'));
}

    // ─── Create / Multi-step form ─────────────────────────────────────────────
    public function create(Request $request)
    {

        $courseId = $request->course_id;
        $course = Course::find($request->course_id);
        $courses = Course::where('course_category_id', 1)->get();   // adjust if needed
        $batches = Batch::where('status', 'pending')->get();
         $batch = Batch::where('course_id', $courseId)
        ->whereDate('batch_start_date', '<=', now())
        ->whereDate('batch_end_date', '>=', now())
        ->where('status', 'pending')
        ->first();

        return view('pages.applications.create', compact('courses', 'courseId', 'course', 'batches', 'batch'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {

        $studentApplication = StudentApplication::where('batch_id', $request->batch_id)
        ->where('course_id', $request->course_id)->count();
         $course = Course::find($request->course_id);
         $batchStatusCount = $course->per_batch_count - $studentApplication;

         if ($batchStatusCount <= 0) {
    return back()->with('warning', "Batch Completed");
}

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
        $data['terms_and_confitions']  = $request->boolean('terms_and_confitions');
        $data['privacy_policy']  = $request->boolean('privacy_policy');
        $data['return_policy']  = $request->boolean('return_policy');
        $data['medical_standard_med']  = $request->boolean('medical_standard_med');
        $data['student_id']  = Auth::user()->id;
        $data['course_code']  = $course->course_code;

        $data['status'] = ($step >= 7) ? 'submitted' : 'draft';

        $application = StudentApplication::create($data);

        if ($step >= 7) {
            return redirect()->route('application.show', $application)
                ->with('success', "Application submitted successfully! Your application number is {$application->application_number}");
        }

        return redirect()->route('application.edit', [$application, 'step' => $step + 1])
            ->with('success', "Step {$step} saved. Please continue.");
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show($id)
    {
        $application = StudentApplication::with('paymentHistory', 'batch')->find($id);

        return view('pages.applications.show', compact('application'));
    }

    // ─── Edit ─────────────────────────────────────────────────────────────────
    public function edit(StudentApplication $application, Request $request)
    {

        $step    = (int) $request->query('step', 1);
        $courses = \App\Models\Course::all();
        $batches = \App\Models\Batch::all();

        $batch = Batch::where('course_id', $application->course_id)
        ->whereDate('application_start_date', '<=', now())
        ->whereDate('application_end_date', '>=', now())
        ->where('status', 'pending')
        ->first();

         $start = Carbon::parse($batch->application_start_date);
        $end   = Carbon::parse($batch->application_end_date);

        // 👇 Duration (human readable)
        $duration = $start->diffForHumans($end, [
            'parts' => 3,      // year, month, day split
            'short' => false,  // full format
            'syntax' => Carbon::DIFF_ABSOLUTE
        ]);


        return view('pages.applications.edit', compact('application', 'step', 'courses', 'batch', 'batches', 'duration'));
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
        if ($request->has('terms_and_confitions')) $data['terms_and_confitions'] = $request->boolean('terms_and_confitions');
        if ($request->has('privacy_policy')) $data['privacy_policy'] = $request->boolean('privacy_policy');
        if ($request->has('return_policy')) $data['return_policy'] = $request->boolean('return_policy');

        // Auto-submit on final step
        if ($step >= 7 && $application->status === 'draft') {
            $data['status'] = 'submitted';
        }

        $application->update($data);

        if ($step >= 7) {

            if($application->admission_fees_status == 'not_paid')
                {
            return view('pages.applications.payment', compact('application'));
                }
                else
                    {
                return redirect()->route('application.show', $application)
                ->with('success', 'Application submitted successfully!');
                    }



        }

        return redirect()->route('application.edit', [$application, 'step' => $step + 1])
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

        return redirect()->route('application.index')
            ->with('success', 'Application deleted successfully.');
    }

    // ─── Update Status (Admin action) ─────────────────────────────────────────
//    public function updateStatus(Request $request, StudentApplication $application)
// {
//     $request->validate([
//         'status' => 'required|in:draft,submitted,under_review,approved,rejected',
//     ]);

//     $application->update(['status' => $request->status]);

//     // 📧 Send Mail
//     if (!empty($application->email)) {
//         Mail::to($application->email)
//             ->send(new ApplicationStatusMail($application));
//     }

//     return back()->with('success', "Application status updated to '{$request->status}' and email sent.");
// }

public function updateStatus(Request $request, StudentApplication $application)
{
    $request->validate([
        'status' => 'required|in:draft,submitted,under_review,approved,rejected',
    ]);

    // If status is approved → generate application number
    if ($request->status === 'approved' && empty($application->application_number)) {

        $course = Course::find($application->course_id);

        if (!$course || !$course->course_code) {
            throw new \Exception("Course code is required");
        }

        $courseCode = $course->course_code;

        // Get last application for same course

        $lastApplication = StudentApplication::where('course_id', $application->course_id)
            ->whereNotNull('application_number')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastApplication) {
            $parts = explode('-', $lastApplication->application_number);
            $lastNumber = isset($parts[1]) ? (int)$parts[1] : 0; // because now format changed
            $nextNumber = $lastNumber + 1;

        } else {
            $nextNumber = 100;
        }

        // Format: JNS26-2026-101
        $applicationNumber = $courseCode . date("Y") . '-' . $nextNumber;

        $application->application_number = $applicationNumber;
    }

    // Update status
    $application->status = $request->status;
    $application->save();

    // 📧 Send Mail
    if (!empty($application->email)) {
        Mail::to($application->email)
            ->send(new ApplicationStatusMail($application));
    }

    return back()->with('success', "Application status updated to '{$request->status}' and email sent.");
}


    // ─── Step Validation Helper ───────────────────────────────────────────────
    private function validateStep(Request $request, int $step): array
    {
        $rules = match ($step) {
            1 => [
                'course_id'      => 'required|integer',
                'batch_id'       => 'required|integer',
                // 'admission_fees' => 'required|numeric|min:0',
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


    public function admissionFees($applicationId)
    {
        return view('pages.applications.admission_fees', $applicationId);
    }

    public function export(Request $request)
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // 🔹 Header
    $headers = [
        'Application No',
        'Name',
        'Email',
        'Phone',
        'Course',
        'Batch',
        'Status',
        'Applied Date'
    ];

    $sheet->fromArray($headers, NULL, 'A1');

    // 🔹 Query
    $query = StudentApplication::with(['batch', 'course']);

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $data = [];
    foreach ($query->get() as $item) {
        $data[] = [
            $item->application_number,
            $item->first_name . ' ' . $item->last_name,
            $item->email,
            $item->phone_number,
            optional($item->course)->name,
            optional($item->batch)->name,
            ucfirst($item->status),
            $item->created_at->format('d-m-Y'),
        ];
    }

    $sheet->fromArray($data, NULL, 'A2');

    // 🔥 Apply Borders
    $lastRow = count($data) + 1; // +1 for header
    $lastColumn = 'H';

    $sheet->getStyle("A1:{$lastColumn}{$lastRow}")
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(Border::BORDER_THIN);

    // 🔹 Optional: Bold Header
    $sheet->getStyle('A1:H1')->getFont()->setBold(true);

    // 🔹 Auto Size Columns
    foreach (range('A', 'H') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // 🔹 Download
    $writer = new Xlsx($spreadsheet);
    $fileName = 'student_applications.xlsx';

    return response()->streamDownload(function () use ($writer) {
        $writer->save('php://output');
    }, $fileName);
}

public function exportPdf(Request $request)
{
    $query = StudentApplication::with(['batch', 'course']);

    // 🔍 Filters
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

    if ($request->filled('batch_id')) {
        $query->where('batch_id', $request->batch_id);
    }

    if ($request->filled('date_from') && $request->filled('date_to')) {
        $query->whereBetween('created_at', [
            $request->date_from,
            $request->date_to
        ]);
    }

    $applications = $query->get();

    $pdf = Pdf::loadView('pages.applications.pdf', compact('applications'));

    return $pdf->download('student_applications.pdf');
}

public function getBatches($course_id)
{
    $batches = Batch::where('course_id', $course_id)
        ->whereDate('application_start_date', '<=', now())
        ->whereDate('application_end_date', '>=', now())
        ->where('status', 'pending')
        ->get();

    if ($batches->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No batch found'
        ]);
    }

    $course = Course::findOrFail($course_id);

    $formattedBatches = $batches->map(function ($batch) use ($course) {

        $start = \Carbon\Carbon::parse($batch->batch_start_date);
        $end   = \Carbon\Carbon::parse($batch->batch_end_date);



        return [
            'id' => $batch->id,
            'batch_name' => $batch->batch_name,
            'batch_type' => $batch->batch_type,
        ];
    });

    return response()->json([
        'status' => true,
        'data' => $formattedBatches,
        'duration' => $course->duration
    ]);
}

// public function studentPaymentHistory()
// {
//     $roleDetails = Auth::user()->roles->first(); // if using Spatie
//     $role = $roleDetails->name;

//     if($role == 'super admin' || $role == 'Super Admin' || $role == 'Admin' || $role == 'staff')
//         {
//             $studentPayments = StudentPaymentHistory::with('application')->paginate(10);

//         }
//         else
//             {
//                     $userId = Auth::user()->id;
//                 $studentPayments = StudentPaymentHistory::with('application')->where('student_application_id', $userId)->paginate(10);
//             }


//     return view('pages.payments.index', compact('studentPayments'));
// }


public function studentPaymentHistory(Request $request)
{
    $roleDetails = Auth::user()->roles->first();
    $role        = strtolower($roleDetails->name); // normalize once

    // ── Base query ──────────────────────────────────────────────────────────
    $query = StudentPaymentHistory::with(['application.course']);

    if (in_array($role, ['super admin', 'admin', 'staff'])) {
        // admins see all payments
    } else {
        // students see only their own
        $query->where('student_id', Auth::id());
    }

    // ── 📅 Quick Date Preset (skipped if from_date is manually set) ─────────
    if ($request->filled('quick_date') && ! $request->filled('from_date')) {
        [$from, $to] = match($request->quick_date) {
            'today'      => [today(), today()],
            'yesterday'  => [today()->subDay(), today()->subDay()],
            'this_week'  => [now()->startOfWeek(), now()->endOfWeek()],
            'this_month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'this_year'  => [now()->startOfYear(), now()->endOfYear()],
            default      => [null, null],
        };
        if ($from) $query->whereDate('paid_date', '>=', $from);
        if ($to)   $query->whereDate('paid_date', '<=', $to);
    }

    // ── 📅 Manual Date Range ────────────────────────────────────────────────
    if ($request->filled('from_date')) {
        $query->whereDate('paid_date', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('paid_date', '<=', $request->to_date);
    }

    // ── 🔍 Bill No Search ───────────────────────────────────────────────────
    if ($request->filled('bill_no')) {
        $query->where('bill_no', 'like', '%' . $request->bill_no . '%');
    }

    // ── 🔍 Application No Search ────────────────────────────────────────────
    if ($request->filled('application_no')) {
        $query->whereHas('application', function ($q) use ($request) {
            $q->where('application_number', 'like', '%' . $request->application_no . '%');
        });
    }

    // ── 🎓 Course Category Filter ───────────────────────────────────────────
    if ($request->filled('course_category')) {
        $query->whereHas('application.course', function ($q) use ($request) {
            $q->where('course_category_id', $request->course_category);
        });
    }

    // ── 💰 Amount Range ─────────────────────────────────────────────────────
    if ($request->filled('min_amount')) {
        $query->where('paid_amount', '>=', $request->min_amount);
    }
    if ($request->filled('max_amount')) {
        $query->where('paid_amount', '<=', $request->max_amount);
    }

    // ── Paginate (preserve all query strings across pages) ──────────────────
    $studentPayments = $query->latest('paid_date')->paginate(10)->withQueryString();

    return view('pages.payments.index', compact('studentPayments'));
}

    public function getBatchCount($batchId)
    {

        $batchCount = Batch::find($batchId);
        $studentApplication = StudentApplication::where('status','!=', 'draft')->where('batch_id', $batchId)->count();

        return [
            "studentApplicationCount" => $studentApplication,
            "perBatchCount" => $batchCount->per_batch_count,
            "availableSheet" => $batchCount->per_batch_count - $studentApplication
        ];

    }
}
