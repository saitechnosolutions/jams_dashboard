<?php

namespace App\Http\Controllers;

use App\DataTables\StudentOnlineRegistrationDataTable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

use App\Models\Application;
use App\Models\ApplicantContact;
use App\Models\ApplicantPersonal;
use App\Models\ApplicantEducation;
use App\Models\ApplicantMark;
use App\Models\ApplicantDeclaration;
use App\Models\ApplicantDocument;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\StorePersonalRequest;
use App\Http\Requests\StoreEducationRequest;
use App\Http\Requests\StoreDeclarationRequest;
use App\Http\Requests\StoreDocumentsRequest;

use App\Mail\ApplicationSubmittedApplicant;
use App\Mail\ApplicationSubmittedAdmin;

class StudentController extends Controller
{
    // public function studentRegistration()
    // {
    //     return view('pages.students.online-student-registration-form');
    // }

    public function studentRegistration()
    {
        $applications = Application::with('contact', 'personal')
            ->latest()
            ->paginate(20);

        return view('pages.students.online-student-registration-form', compact('applications'));
    }

    public function show(Application $application)
    {
        $application->load([
            'contact', 'personal', 'education',
            'marks', 'declaration', 'documents', 'medical',
        ]);

        return view('pages.students.show', compact('application'));
    }

    private function generateReferenceNo(): string
    {
        do {
            $ref = 'JAMS-' . strtoupper(Str::random(8));
        } while (Application::where('reference_no', $ref)->exists());

        return $ref;
    }

    private function findApplication(int $id): Application
    {
        return Application::findOrFail($id);
    }

    private function serverError(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Server error. Please try again.',
        ], 500);
    }

    public function updateStatus(Request $request, Application $application): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'in:under_review,approved,rejected'],
        ]);

        $application->update(['status' => $request->input('status')]);

        return response()->json(['success' => true, 'status' => $application->status]);
    }

    public function destroy(Application $application): JsonResponse
    {
        $application->delete();
        return response()->json(['success' => true]);
    }

     public function storeContact(StoreContactRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Handle passport photo upload
            $photoPath = null;
            if ($request->hasFile('passport_photo')) {
                $photoPath = $request->file('passport_photo')
                    ->store('applications/photos', 'public');
            }

            // Create master Application record
            $application = Application::create([
                'reference_no'        => $this->generateReferenceNo(),
                'status'              => 'draft',
                'course_bsc_nautical' => $request->boolean('course_bsc_nautical'),
                'course_gp_rating'    => $request->boolean('course_gp_rating'),
                'course_other'        => $request->boolean('course_other'),
                'course_other_name'   => $request->input('course_other_name'),
                'referral_source'     => $request->input('referral_source'),
                'passport_photo'      => $photoPath,
            ]);

            // Save contact details
            ApplicantContact::create([
                'application_id' => $application->id,
                'full_name'      => $request->input('full_name'),
                'address'        => $request->input('address'),
                'pincode'        => $request->input('pincode'),
                'phone'          => $request->input('phone'),
                'mobile'         => $request->input('mobile'),
                'email'          => $request->input('email'),
            ]);

            DB::commit();

            return response()->json([
                'success'        => true,
                'application_id' => $application->id,
                'message'        => 'Contact details saved.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('JAMS storeContact error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

    public function storePersonal(StorePersonalRequest $request): JsonResponse
    {
        try {
            $application = $this->findApplication($request->input('application_id'));

            // Calculate age from DOB
            $dob      = \Carbon\Carbon::parse($request->input('date_of_birth'));
            $ageRef   = \Carbon\Carbon::createFromDate(now()->year, 7, 1);
            $ageDiff  = $dob->diff($ageRef);

            ApplicantPersonal::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'full_name'                => $request->input('full_name'),
                    'date_of_birth'            => $request->input('date_of_birth'),
                    'age_years'                => $ageDiff->y,
                    'age_months'               => $ageDiff->m,
                    'age_days'                 => $ageDiff->d,
                    'gender'                   => $request->input('gender'),
                    'blood_group'              => $request->input('blood_group'),
                    'mother_tongue'            => $request->input('mother_tongue'),
                    'place_of_birth'           => $request->input('place_of_birth'),
                    'religion'                 => $request->input('religion'),
                    'community'                => $request->input('community'),
                    'caste'                    => $request->input('caste'),
                    'father_guardian_name'     => $request->input('father_guardian_name'),
                    'father_occupation'        => $request->input('father_occupation'),
                    'mother_name'              => $request->input('mother_name'),
                    'mother_occupation'        => $request->input('mother_occupation'),
                    'is_indian_citizen'        => $request->boolean('is_indian_citizen'),
                    'family_income_per_annum'  => $request->input('family_income_per_annum'),
                    'permanent_address'        => $request->input('permanent_address'),
                    'pin_code'                 => $request->input('pin_code'),
                    'phone'                    => $request->input('phone'),
                    'father_mobile'            => $request->input('father_mobile'),
                    'mother_mobile'            => $request->input('mother_mobile'),
                    'home_mobile'              => $request->input('home_mobile'),
                    'candidate_mobile'         => $request->input('candidate_mobile'),
                    'candidate_email'          => $request->input('candidate_email'),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Personal details saved.',
            ]);

        } catch (\Throwable $e) {
            Log::error('JAMS storePersonal error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

    public function storeEducation(StoreEducationRequest $request): JsonResponse
    {
        try {
            $application = $this->findApplication($request->input('application_id'));

            // Upsert education header
            ApplicantEducation::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'education_qualification' => $request->input('education_qualification'),
                    'school_college_name'     => $request->input('school_college_name'),
                    'board_university_name'   => $request->input('board_university_name'),
                ]
            );

            // Upsert marks rows
            $levels = ['10th', '12th', 'iti_ncvt', 'degree'];

            foreach ($levels as $level) {
                $key = str_replace(['/', ' '], '_', $level); // safe key prefix

                $english = $request->input("marks.{$level}.english_percentage");
                $total   = $request->input("marks.{$level}.total_percentage");
                $ems     = $request->input("marks.{$level}.ems_percentage");
                $pcm     = $request->input("marks.{$level}.pcm_percentage");

                // Only persist if at least one mark value is provided
                if (!is_null($english) || !is_null($total) || !is_null($ems) || !is_null($pcm)) {
                    ApplicantMark::updateOrCreate(
                        [
                            'application_id'     => $application->id,
                            'qualification_level' => $level,
                        ],
                        [
                            'english_percentage' => $english,
                            'total_percentage'   => $total,
                            'ems_percentage'     => $ems,
                            'pcm_percentage'     => $pcm,
                        ]
                    );
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Education details saved.',
            ]);

        } catch (\Throwable $e) {
            Log::error('JAMS storeEducation error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

    public function storeDeclaration(StoreDeclarationRequest $request): JsonResponse
    {
        try {
            $application = $this->findApplication($request->input('application_id'));

            ApplicantDeclaration::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'declaration_date'  => $request->input('declaration_date'),
                    'declaration_place' => $request->input('declaration_place'),
                    'agreed_to_terms'   => $request->boolean('agreed_to_terms'),
                    'agreed_at'         => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Declaration saved.',
            ]);

        } catch (\Throwable $e) {
            Log::error('JAMS storeDeclaration error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

     public function storeDocuments(StoreDocumentsRequest $request): JsonResponse
    {
        try {
            $application = $this->findApplication($request->input('application_id'));

            $documentTypes = [
                '10th_marksheet',
                '12th_marksheet',
                'transfer_certificate',
                'passport',
                'community_certificate',
                'birth_certificate',
                'medical_fitness_certificate',
                'passport_size_photo',
                'diploma_marksheet',
                'degree_marksheet',
                'provisional_degree_certificate',
                'stamp_size_photo',
            ];

            foreach ($documentTypes as $type) {
                $fileKey = 'doc_' . $type; // e.g. doc_10th_marksheet
                if ($request->hasFile($fileKey)) {
                    $file = $request->file($fileKey);

                    // Store in private storage
                    $path = $file->store(
                        "applications/{$application->id}/documents",
                        'public'
                    );

                    // Remove old record for this type if re-uploaded
                    ApplicantDocument::where('application_id', $application->id)
                        ->where('document_type', $type)
                        ->delete();

                    ApplicantDocument::create([
                        'application_id' => $application->id,
                        'document_type'  => $type,
                        'document_name'  => $file->getClientOriginalName(),
                        'file_path'      => $path,
                        'file_type'      => $file->getClientOriginalExtension(),
                        'file_size'      => $file->getSize(),
                        'is_original'    => false,
                        'is_attested'    => false,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Documents uploaded.',
            ]);

        } catch (\Throwable $e) {
            Log::error('JAMS storeDocuments error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

    public function submit(Request $request): JsonResponse
    {
        $request->validate([
            'application_id' => ['required', 'integer', 'exists:applications,id'],
        ]);

        try {
            $application = Application::with([
                'contact',
                'personal',
                'education',
                'marks',
                'declaration',
                'documents',
            ])->findOrFail($request->input('application_id'));

            // Guard: already submitted
            if ($application->status === 'submitted') {
                return response()->json([
                    'success'      => true,
                    'reference_no' => $application->reference_no,
                    'message'      => 'Already submitted.',
                ]);
            }

            // Ensure required documents are uploaded
            $requiredDocs = [
                '10th_marksheet',
                '12th_marksheet',
                'transfer_certificate',
                'passport',
                'community_certificate',
                'birth_certificate',
                'medical_fitness_certificate',
                'passport_size_photo',
            ];

            $uploadedTypes = $application->documents->pluck('document_type')->toArray();
            $missing = array_diff($requiredDocs, $uploadedTypes);

            if (!empty($missing)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required documents: ' . implode(', ', $missing),
                    'missing_documents' => $missing,
                ], 422);
            }

            DB::beginTransaction();

            // Mark as submitted
            $application->update(['status' => 'submitted']);

            // ── Send Emails ──────────────────────────────────────────────────

            $applicantEmail = $application->contact->email
                ?? $application->personal->candidate_email
                ?? null;

            // 1. Confirmation mail to applicant
            if ($applicantEmail) {
                Mail::to($applicantEmail)
                    ->send(new ApplicationSubmittedApplicant($application));
            }

            // 2. Notification mail to admin/college
            $adminEmail = config('jams.admin_email', 'kesavaraj@saitechnosolutions.net');
            Mail::to($adminEmail)
                ->send(new ApplicationSubmittedAdmin($application));

            DB::commit();

            return response()->json([
                'success'      => true,
                'reference_no' => $application->reference_no,
                'message'      => 'Application submitted successfully!',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('JAMS submit error: ' . $e->getMessage());
            return $this->serverError();
        }
    }

    public function success(string $referenceNo)
    {
        $application = Application::where('reference_no', $referenceNo)
            ->with('contact', 'personal')
            ->firstOrFail();

        return view('application.success', compact('application'));
    }

    public function onlineRegisteredStudents(StudentOnlineRegistrationDataTable $dataTable)
    {

        return $dataTable->render('pages.students.online-registered-student-details');
        // return view('pages.students.online-registered-student-details');
    }
}