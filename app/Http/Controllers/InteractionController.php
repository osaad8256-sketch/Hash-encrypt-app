<?php

namespace App\Http\Controllers;

use App\Models\Support;
use App\Models\Like;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteractionController extends Controller
{
    // ===== نظام الدعم =====
    public function support(Request $request)
    {
        $request->validate([
            'amount' => 'nullable|numeric|min:1',
            'message' => 'nullable|string|max:500',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $support = Support::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount ?? 0,
            'message' => $request->message,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return back()->with('success', '✅ شكراً لدعمك!');
    }

    // ===== نظام الإعجاب =====
    public function like(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string',
            'is_like' => 'required|boolean',
        ]);

        $like = Like::where('user_id', Auth::id())
            ->where('service_name', $request->service_name)
            ->first();

        if ($like) {
            $like->update(['is_like' => $request->is_like]);
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'service_name' => $request->service_name,
                'is_like' => $request->is_like,
            ]);
        }

        return response()->json(['success' => true]);
    }

    // ===== نظام التقييم =====
    public function rate(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'service_name' => $request->service_name,
            ],
            ['rating' => $request->rating]
        );

        return response()->json(['success' => true]);
    }

    // ===== جلب إحصائيات التفاعل =====
    public function getStats($serviceName)
    {
        $likes = Like::where('service_name', $serviceName)
            ->where('is_like', true)
            ->count();

        $dislikes = Like::where('service_name', $serviceName)
            ->where('is_like', false)
            ->count();

        $rating = Rating::where('service_name', $serviceName)->avg('rating');

        $supports = Support::count();
        $supporters = Support::with('user')->latest()->take(10)->get();

        return response()->json([
            'likes' => $likes,
            'dislikes' => $dislikes,
            'rating' => round($rating ?? 0, 1),
            'supports' => $supports,
            'supporters' => $supporters,
        ]);
    }

    // ===== عرض الداعمين =====
    public function supporters()
    {
        $supporters = Support::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('interaction.supporters', compact('supporters'));
    }
}
