<?php

namespace App\Http\Controllers;

use App\Models\EarlyAccessClaim;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EarlyAccessController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'marketing_consent' => ['nullable', 'boolean'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 254 karakter.',
        ]);

        $email = $validated['email'];
        $consent = (bool) ($validated['marketing_consent'] ?? false);

        $existing = EarlyAccessClaim::where('email', $email)->first();

        if ($existing) {
            if ($consent && !$existing->marketing_consent) {
                $existing->update(['marketing_consent' => true]);
            }

            $payload = [
                'success' => true,
                'already_registered' => true,
                'message' => 'Email ini sudah terdaftar di daftar Early Access FOMO.',
                'count' => EarlyAccessClaim::count(),
                'avatars' => EarlyAccessClaim::latestAvatars(),
            ];

            return $request->expectsJson()
                ? response()->json($payload, 200)
                : back()->with('early_access_status', $payload['message']);
        }

        EarlyAccessClaim::create([
            'email' => $email,
            'marketing_consent' => $consent,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 512, ''),
        ]);

        $payload = [
            'success' => true,
            'already_registered' => false,
            'message' => 'Terima kasih! Kamu berhasil bergabung di Early Access FOMO.',
            'count' => EarlyAccessClaim::count(),
            'avatars' => EarlyAccessClaim::latestAvatars(),
        ];

        return $request->expectsJson()
            ? response()->json($payload, 201)
            : back()->with('early_access_status', $payload['message']);
    }
}
