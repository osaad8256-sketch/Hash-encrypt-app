<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        // ===== البحث =====
        $search = $request->input('search');

        $users = User::select('id', 'name', 'email')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%")
                             ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->get();

        return view('admin.email.index', compact('users', 'search'));
    }

    public function send(Request $request)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $request->validate([
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $recipients = User::whereIn('id', $request->recipients)->get();
        $subject = $request->subject;
        $body = $request->message;

        $successCount = 0;
        $failCount = 0;

        foreach ($recipients as $user) {
            try {
                Mail::send([], [], function ($message) use ($user, $subject, $body) {
                    $message->to($user->email, $user->name)
                            ->subject($subject)
                            ->html($body);
                });
                $successCount++;
            } catch (\Exception $e) {
                $failCount++;
                Log::error('Email failed to: ' . $user->email . ' - ' . $e->getMessage());
            }
        }

        $message = "✅ Successfully sent to $successCount user(s)";
        if ($failCount > 0) {
            $message .= ", failed to send to $failCount user(s)";
        }

        return redirect()->route('admin.email.index')
            ->with('success', $message);
    }
}
