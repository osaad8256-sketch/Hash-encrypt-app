<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'message' => 'nullable|string|max:500',
            ]);

            // لو المستخدم قيم قبل كده، نحدّث بدل ما نضيف جديد
            $feedback = Feedback::where('user_id', Auth::id())->first();

            if ($feedback) {
                $feedback->update([
                    'rating' => $request->rating,
                    'message' => $request->message,
                    'page_url' => $request->page_url ?? url()->previous(),
                ]);
                Log::info('Feedback updated for user: ' . Auth::id());
            } else {
                Feedback::create([
                    'user_id' => Auth::id(),
                    'rating' => $request->rating,
                    'message' => $request->message,
                    'page_url' => $request->page_url ?? url()->previous(),
                ]);
                Log::info('Feedback created for user: ' . Auth::id());
            }

            return response()->json(['success' => true, 'message' => '✅ شكراً لتقييمك!']);
        } catch (\Exception $e) {
            Log::error('Feedback error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function stats()
    {
        $total = Feedback::count();
        $average = Feedback::avg('rating');
        $ratings = Feedback::selectRaw('rating, count(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get();

        return response()->json([
            'total' => $total,
            'average' => round($average ?? 0, 1),
            'ratings' => $ratings,
        ]);
    }

    public function adminStats()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $total = Feedback::count();
        $average = Feedback::avg('rating');
        $ratings = Feedback::selectRaw('rating, count(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->get();
        $latest = Feedback::with('user')->latest()->take(20)->get();

        return view('admin.feedback', compact('total', 'average', 'ratings', 'latest'));
    }

    // ===== عرض آراء العملاء =====
    public function testimonials()
    {
        $feedbacks = Feedback::with('user')
            ->orderBy('created_at', 'desc')
            ->take(30)
            ->get();

        $stats = [
            'total' => Feedback::count(),
            'average' => round(Feedback::avg('rating') ?? 0, 1),
            'five_star' => Feedback::where('rating', 5)->count(),
            'four_star' => Feedback::where('rating', 4)->count(),
        ];

        return view('feedback.testimonials', compact('feedbacks', 'stats'));
    }

    // ===== عرض تقييم المستخدم الحالي =====
    public function userFeedback()
    {
        $feedback = Feedback::where('user_id', Auth::id())->first();

        return response()->json([
            'has_rated' => $feedback ? true : false,
            'rating' => $feedback ? $feedback->rating : 0,
            'message' => $feedback ? $feedback->message : null,
        ]);
    }
}
