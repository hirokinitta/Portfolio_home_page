<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    /**
     * POST /api/contact
     *
     * スパム対策:
     *   1. ハニーポットフィールド (website) が埋まっていたら即拒否
     *   2. ThrottleRequests ミドルウェアでレート制限（routes/api.php で設定）
     *   3. reCAPTCHA token の検証（実装は app/Services/RecaptchaService.php）
     */
    public function store(Request $request): JsonResponse
    {
        // ── Honeypot check ─────────────────────────────────────────────────
        if ($request->filled('website')) {
            // Bot に気づかれないよう 200 を返す
            return response()->json(['ok' => true]);
        }

        // ── Validation ─────────────────────────────────────────────────────
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email:rfc,dns', 'max:255'],
            'message'        => ['required', 'string', 'min:10', 'max:5000'],
            'recaptcha_token'=> ['nullable', 'string'],  // Sprint 2 で必須化
        ]);

        // ── Persist ────────────────────────────────────────────────────────
        $contact = ContactMessage::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'message'    => $validated['message'],
            'user_agent' => $request->userAgent(),
            'ip_hash'    => ContactMessage::hashIp($request->ip()),
        ]);

        // ── Notify (Sprint 2 で Mail/Slack 実装) ───────────────────────────
        // Mail::to(config('mail.admin_address'))->queue(new ContactReceived($contact));

        return response()->json(['ok' => true], 201);
    }
}
