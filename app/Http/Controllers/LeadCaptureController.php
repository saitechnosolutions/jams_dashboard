<?php

// app/Http/Controllers/Api/LeadCaptureController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadCaptureRequest;
use App\Mail\LeadAdminNotification;
use App\Mail\LeadUserConfirmation;
use App\Models\LeadCapture;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadCaptureController extends Controller
{
    /**
     * POST /api/leads
     *
     * 1. Validate (handled by LeadCaptureRequest — returns 422 on failure)
     * 2. Persist to database
     * 3. Dispatch queued emails: admin notification + user auto-reply
     * 4. Return JSON success response
     */
    public function store(LeadCaptureRequest $request): JsonResponse
    {
        // ── 1. Persist ────────────────────────────────────────────────────────
        $lead = LeadCapture::create($request->validated());

        // ── 2. Queue emails ───────────────────────────────────────────────────
        // Both mails are dispatched onto the queue (QUEUE_CONNECTION in .env).
        // If you want synchronous sending during development, change ::queue()
        // to ::send() or set QUEUE_CONNECTION=sync in your .env.
        try {
            // Admin notification — goes to the address in config('mail.admin_address')
            Mail::to('kesavaraj@saitechnosolutions.net')
                ->send(new LeadAdminNotification($lead));

            // // User auto-reply
            // Mail::to($lead->email)
            //     ->queue(new LeadUserConfirmation($lead));

        } catch (\Throwable $e) {
            // Email failure must never break the API response.
            // Log the error and continue — the lead is already saved.
            Log::error('LeadCapture: failed to queue emails', [
                'lead_id' => $lead->id,
                'error'   => $e->getMessage(),
            ]);
        }

        // ── 3. Respond ────────────────────────────────────────────────────────
        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your enquiry has been received. We will contact you shortly.',
            'data'    => [
                'id'      => $lead->id,
                'name'    => $lead->name,
                'email'   => $lead->email,
                'course'  => $lead->course,
            ],
        ], 201);
    }

    /**
     * GET /api/leads/courses
     *
     * Returns the list of valid course options so the front-end can
     * populate the radio buttons dynamically from one source of truth.
     */
    public function courses(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => LeadCapture::COURSES,
        ]);
    }
}
