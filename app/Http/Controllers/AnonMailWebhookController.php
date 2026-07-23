<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ProxiedMail\Client\Facades\ApiFacade;
use App\Models\TempEmail;
use App\Models\TempEmailMessage;

class AnonMailWebhookController extends Controller
{
    public function incoming(Request $request)
    {
        // استقبال الإيميل من ProxiedMail Webhook
        $data = $request->all();
        
        $recipient = $data['to'] ?? $data['recipient'] ?? '';
        $sender = $data['from'] ?? $data['sender'] ?? 'unknown@unknown.com';
        $subject = $data['subject'] ?? 'بدون موضوع';
        $body = $data['text'] ?? $data['body'] ?? $data['html'] ?? '';

        // البحث عن البريد المؤقت في الداتابيز
        $tempEmail = TempEmail::where('email_address', $recipient)
            ->where('is_active', true)
            ->first();

        if ($tempEmail) {
            TempEmailMessage::create([
                'temp_email_id' => $tempEmail->id,
                'sender' => $sender,
                'subject' => $subject,
                'content' => $body,
                'received_at' => now(),
            ]);

            return response()->json(['status' => 'success'], 200);
        }

        return response()->json(['status' => 'not_found'], 404);
    }
}