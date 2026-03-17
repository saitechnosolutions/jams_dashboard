<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;
use App\Models\StudentApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // public function index(Request $request)
    // {

    //     if (view()->exists($request->path())) {
    //         return view($request->path());
    //     } else {
    //         abort(404);
    //     }
    // }

    public function index()
    {
        return view('pages.dashboard.admin-dashboard');
    }

    public function studentDashboard(Request $request)
    {

   $student = Auth::user();

        // ── All applications for this student ─────────────────────────────────
        $applications = StudentApplication::where('student_id', $student->id)
                            ->with(['course'])
                            ->latest()
                            ->get();

        // ── Active / selected application (tab switching) ─────────────────────
        // Student can switch between applications via ?app_id=xx
        $selectedId  = $request->query('app_id');
        $application = $selectedId
            ? $applications->firstWhere('id', $selectedId)
            : $applications->first();

        // ── Per-application: profile completion ───────────────────────────────
        $profileFields = [
            'first_name', 'last_name', 'date_of_birth', 'gender',
            'whatsapp_number', 'email', 'present_address',
            'father_first_name', 'tenth_school_name',
        ];
        $docFields = [
            'doc_passport_photo', 'doc_tenth_marksheet', 'doc_twelfth_marksheet',
            'doc_community_certificate', 'doc_birth_certificate', 'doc_medical_fitness',
        ];

        $completedProfile = 0;
        $completedDocs    = 0;
        $profilePct       = 0;

        if ($application) {
            foreach ($profileFields as $f) {
                if (!empty($application->$f)) $completedProfile++;
            }
            foreach ($docFields as $f) {
                if (!empty($application->$f)) $completedDocs++;
            }
            $profilePct = round(
                (($completedProfile + $completedDocs) / (count($profileFields) + count($docFields))) * 100
            );
        }

        // ── Document checklist ────────────────────────────────────────────────
        $documents = [
            ['key' => 'doc_passport_photo',        'label' => 'Passport Size Photo'],
            ['key' => 'doc_tenth_marksheet',        'label' => '10th Mark Sheet'],
            ['key' => 'doc_twelfth_marksheet',      'label' => '12th Mark Sheet'],
            ['key' => 'doc_degree_certificate',     'label' => 'Degree / Diploma Certificate'],
            ['key' => 'doc_tc_migration',           'label' => 'TC / Migration Certificate'],
            ['key' => 'doc_community_certificate',  'label' => 'Community Certificate'],
            ['key' => 'doc_birth_certificate',      'label' => 'Birth Certificate'],
            ['key' => 'doc_medical_fitness',        'label' => 'Medical Fitness Certificate'],
        ];

        // ── Status step map ───────────────────────────────────────────────────
        $statusSteps = [
            'draft'        => 1,
            'submitted'    => 2,
            'under_review' => 3,
            'approved'     => 4,
            'rejected'     => 4,   // rejected stays on step 4 but shown differently
            'enrolled'     => 5,
        ];
        $currentStep = $statusSteps[$application?->status ?? 'draft'] ?? 1;

        // ── Summary stats across ALL applications ─────────────────────────────
        $allStats = [
            'total'        => $applications->count(),
            'approved'     => $applications->where('status', 'approved')->count(),
            'under_review' => $applications->where('status', 'under_review')->count(),
            'draft'        => $applications->where('status', 'draft')->count(),
            'rejected'     => $applications->where('status', 'rejected')->count(),
        ];

        // ── Notifications for selected application ────────────────────────────
        $notifications = $this->buildNotifications($application, $applications->count());

        // ── Latest news ───────────────────────────────────────────────────────
        $latestNews = News::where('status', 'active')->latest('date')->take(3)->get();

        // ── Upcoming dates ────────────────────────────────────────────────────
        $upcomingDates = [
            ['label' => 'Document Submission Deadline', 'date' => now()->addDays(9),  'color' => 'danger'],
            ['label' => 'Admission Confirmation',        'date' => now()->addDays(16), 'color' => 'warning'],
            ['label' => 'Orientation Day',               'date' => now()->addDays(25), 'color' => 'info'],
            ['label' => 'Course Start Date',             'date' => now()->addDays(30), 'color' => 'success'],
        ];

        return view('pages.dashboard.student-dashboard', compact(
            'student',
            'applications',         // all applications
            'application',          // currently selected
            'allStats',
            'profilePct',
            'completedProfile',
            'completedDocs',
            'documents',
            'currentStep',
            'notifications',
            'latestNews',
            'upcomingDates',
            'profileFields',
            'docFields'
        ));
    }

    // ── Build contextual notifications ────────────────────────────────────────
    private function buildNotifications(?StudentApplication $app, int $totalApps): array
    {
        $notes = [];

        if (!$app) {
            $notes[] = ['type' => 'warning', 'icon' => 'bi-exclamation-triangle-fill',
                        'message' => 'You have not submitted any application yet.',
                        'action' => ['label' => 'Start Now', 'url' => route('application.create')]];
            return $notes;
        }

        if ($app->status === 'approved') {
            $notes[] = ['type' => 'success', 'icon' => 'bi-patch-check-fill',
                        'message' => "Congratulations! Your application for <strong>{$app->course?->name}</strong> has been approved.",
                        'action' => null];
        }

        if ($app->status === 'rejected') {
            $notes[] = ['type' => 'danger', 'icon' => 'bi-x-circle-fill',
                        'message' => "Your application for <strong>{$app->course?->name}</strong> was not approved. You may apply for another course.",
                        'action' => ['label' => 'Apply Again', 'url' => route('application.create')]];
        }

        if ($app->status === 'under_review') {
            $notes[] = ['type' => 'info', 'icon' => 'bi-hourglass-split',
                        'message' => "Your application for <strong>{$app->course?->name}</strong> is currently under review.",
                        'action' => null];
        }

        if ($app->status === 'draft') {
            $notes[] = ['type' => 'warning', 'icon' => 'bi-pencil-square',
                        'message' => "Your application for <strong>{$app->course?->name}</strong> is saved as a draft. Please complete and submit it.",
                        'action' => ['label' => 'Complete Application',
                                     'url'   => route('application.edit', [$app, 'step' => 1])]];
        }

        if (empty($app->doc_passport_photo)) {
            $notes[] = ['type' => 'danger', 'icon' => 'bi-exclamation-circle-fill',
                        'message' => 'Passport size photo is missing.',
                        'action' => ['label' => 'Upload', 'url' => route('application.edit', [$app, 'step' => 6])]];
        }

        if (empty($app->doc_tenth_marksheet)) {
            $notes[] = ['type' => 'danger', 'icon' => 'bi-exclamation-circle-fill',
                        'message' => '10th mark sheet is missing.',
                        'action' => ['label' => 'Upload', 'url' => route('application.edit', [$app, 'step' => 6])]];
        }

        if (empty($app->aadhar_number)) {
            $notes[] = ['type' => 'warning', 'icon' => 'bi-shield-exclamation',
                        'message' => 'Aadhar number is missing from your profile.',
                        'action' => ['label' => 'Update', 'url' => route('application.edit', [$app, 'step' => 2])]];
        }

        if ($totalApps > 1) {
            $notes[] = ['type' => 'secondary', 'icon' => 'bi-layers',
                        'message' => "You have <strong>{$totalApps} applications</strong> in total. Use the tabs above to switch between them.",
                        'action' => null];
        }

        return $notes;


    }

    public function adminDashboard()
    {
        // ── Application Stats ─────────────────────────────────────────────────
        $appStats = [
            'total'        => StudentApplication::count(),
            'draft'        => StudentApplication::where('status', 'draft')->count(),
            'submitted'    => StudentApplication::where('status', 'submitted')->count(),
            'under_review' => StudentApplication::where('status', 'under_review')->count(),
            'approved'     => StudentApplication::where('status', 'approved')->count(),
            'rejected'     => StudentApplication::where('status', 'rejected')->count(),
            'today'        => StudentApplication::whereDate('created_at', today())->count(),
            'this_week'    => StudentApplication::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month'   => StudentApplication::whereMonth('created_at', now()->month)
                                                 ->whereYear('created_at', now()->year)->count(),
        ];

        // ── Content Stats ─────────────────────────────────────────────────────
        $contentStats = [
            'news_total'      => News::count(),
            'news_active'     => News::where('status', 'active')->count(),
            'gallery_total'   => Gallery::count(),
            'gallery_active'  => Gallery::where('is_active', true)->count(),
            'students_total'  => User::count(),   // adjust role filter if needed
        ];

        // ── Applications by Course ────────────────────────────────────────────
        $byCourse = StudentApplication::select('course_id', DB::raw('count(*) as total'))
                        ->with('course')
                        ->groupBy('course_id')
                        ->orderByDesc('total')
                        ->take(6)
                        ->get();

        // ── Monthly Applications (last 6 months) ──────────────────────────────
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyData[] = [
                'label' => $month->format('M Y'),
                'count' => StudentApplication::whereYear('created_at', $month->year)
                                             ->whereMonth('created_at', $month->month)
                                             ->count(),
            ];
        }



        // ── Status Distribution (for donut chart) ─────────────────────────────
        $statusDistribution = [
            ['label' => 'Draft',        'count' => $appStats['draft'],        'color' => '#6c757d'],
            ['label' => 'Submitted',    'count' => $appStats['submitted'],    'color' => '#0dcaf0'],
            ['label' => 'Under Review', 'count' => $appStats['under_review'], 'color' => '#ffc107'],
            ['label' => 'Approved',     'count' => $appStats['approved'],     'color' => '#198754'],
            ['label' => 'Rejected',     'count' => $appStats['rejected'],     'color' => '#dc3545'],
        ];

        // ── Recent Applications ───────────────────────────────────────────────
        $recentApplications = StudentApplication::with(['course'])
                                  ->latest()
                                  ->take(8)
                                  ->get();

        // ── Recent News ───────────────────────────────────────────────────────
        $recentNews = News::latest()->take(5)->get();

        // ── Applications needing action ───────────────────────────────────────
        $pendingReview = StudentApplication::where('status', 'submitted')
                             ->with(['course'])
                             ->latest()
                             ->take(5)
                             ->get();

        // ── Gender breakdown ──────────────────────────────────────────────────
        $genderBreakdown = StudentApplication::select('gender', DB::raw('count(*) as total'))
                               ->whereNotNull('gender')
                               ->groupBy('gender')
                               ->pluck('total', 'gender');

        // ── Community breakdown ───────────────────────────────────────────────
        $communityBreakdown = StudentApplication::select('community', DB::raw('count(*) as total'))
                                  ->whereNotNull('community')
                                  ->groupBy('community')
                                  ->orderByDesc('total')
                                  ->take(5)
                                  ->pluck('total', 'community');

        return view('pages.dashboard.admin-dashboard', compact(
            'appStats',
            'contentStats',
            'byCourse',
            'monthlyData',
            'statusDistribution',
            'recentApplications',
            'recentNews',
            'pendingReview',
            'genderBreakdown',
            'communityBreakdown'
        ));
    }

}
