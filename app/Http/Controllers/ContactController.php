<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactSubmissionRequest;
use App\Mail\ContactFormAutoReply;
use App\Mail\ContactFormSubmitted;
use App\Models\ContactSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // ─── POST /api/contact ─────────────────────────────────────────────────────

    /**
     * Store a new contact form submission, trigger emails.
     */
    public function store(ContactSubmissionRequest $request): JsonResponse
    {

        DB::beginTransaction();

        try {
            // 1. Persist to database
            $submission = ContactSubmission::create($request->validated());

            // Eager-load course for email templates
            $submission->load('course');

            DB::commit();

            // 2. Send notification to admin
            Mail::to(config('mail.admin_address', config('mail.from.address')))
                ->send(new ContactFormSubmitted($submission));

            // 3. Send auto-reply to user
            Mail::to($submission->email)
                ->send(new ContactFormAutoReply($submission));

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('ContactSubmission::store failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for reaching out! We will get back to you shortly.',
            'data'    => [
                'id'         => $submission->id,
                'full_name'  => $submission->full_name,
                'email'      => $submission->email,
                'course'     => $submission->course?->name,
                'status'     => $submission->status,
                'created_at' => $submission->created_at->toIso8601String(),
            ],
        ], 201);
    }

    // ─── GET /api/contact ──────────────────────────────────────────────────────

    /**
     * List all submissions (admin use — protect with auth middleware in routes).
     */
    public function index(Request $request): JsonResponse
    {
        $query = ContactSubmission::with('course')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name',  'like', "%{$s}%")
                  ->orWhere('email',      'like', "%{$s}%")
                  ->orWhere('mobile_number', 'like', "%{$s}%");
            });
        }

        $submissions = $query->paginate($request->integer('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $submissions->map(fn($s) => $this->format($s)),
            'meta'    => [
                'current_page' => $submissions->currentPage(),
                'last_page'    => $submissions->lastPage(),
                'per_page'     => $submissions->perPage(),
                'total'        => $submissions->total(),
            ],
        ]);
    }

    // ─── GET /api/contact/{id} ─────────────────────────────────────────────────

    /**
     * Show a single submission.
     */
    public function show(ContactSubmission $contactSubmission): JsonResponse
    {
        // Mark as Read if it was New
        if ($contactSubmission->status === 'New') {
            $contactSubmission->update([
                'status'  => 'Read',
                'read_at' => now(),
            ]);
        }

        $contactSubmission->load('course');

        return response()->json([
            'success' => true,
            'data'    => $this->format($contactSubmission, full: true),
        ]);
    }

    // ─── DELETE /api/contact/{id} ──────────────────────────────────────────────

    /**
     * Soft-delete a submission.
     */
    public function destroy(ContactSubmission $contactSubmission): JsonResponse
    {
        $contactSubmission->delete();

        return response()->json([
            'success' => true,
            'message' => 'Submission deleted successfully.',
        ]);
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    private function format(ContactSubmission $s, bool $full = false): array
    {
        $base = [
            'id'             => $s->id,
            'full_name'      => $s->full_name,
            'first_name'     => $s->first_name,
            'last_name'      => $s->last_name,
            'email'          => $s->email,
            'mobile_number'  => $s->mobile_number,
            'course_id'      => $s->course_id,
            'course_name'    => $s->course?->name,
            'status'         => $s->status,
            'created_at'     => $s->created_at->toIso8601String(),
        ];

        if ($full) {
            $base['message'] = $s->message;
            $base['read_at'] = $s->read_at?->toIso8601String();
            $base['updated_at'] = $s->updated_at->toIso8601String();
        }

        return $base;
    }


}
