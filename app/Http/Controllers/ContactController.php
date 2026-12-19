<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(ContactMessageRequest $request): JsonResponse
    {
        if ($request->filled('website')) {
            return response()->json(['success' => true]);
        }

        $validated = $request->validated();

        ContactMessage::create($validated);

        try {
            Mail::to(Setting::get('contact_email', 'hello@thgo.me'))
                ->send(new ContactMessageReceived($validated));
        } catch (\Exception $e) {
            logger()->error('Mail failed: '.$e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Message sent successfully!']);
    }
}
