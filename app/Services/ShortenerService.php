<?php

namespace App\Services;

use App\Models\ShortLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortenerService
{
    public function shorten(string $url, ?int $expiryDays = null): ShortLink
    {
        $code = $this->generateUniqueCode();

        return ShortLink::create([
            'user_id' => Auth::id(),
            'original_url' => $url,
            'code' => $code,
            'expires_at' => $expiryDays ? now()->addDays($expiryDays) : null,
            'is_active' => true,
        ]);
    }

    public function getByCode(string $code): ?ShortLink
    {
        return ShortLink::where('code', $code)
            ->where('is_active', true)
            ->first();
    }

    public function getAll()
    {
        return ShortLink::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function incrementClicks(ShortLink $link): void
    {
        $link->increment('clicks');
    }

    public function delete(int $id): bool
    {
        $link = ShortLink::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($link) {
            return $link->delete();
        }

        return false;
    }

    public function getStats(): array
    {
        $total = ShortLink::where('user_id', Auth::id())->count();
        $active = ShortLink::where('user_id', Auth::id())
            ->where('is_active', true)
            ->count();
        $totalClicks = ShortLink::where('user_id', Auth::id())->sum('clicks');

        return [
            'total' => $total,
            'active' => $active,
            'clicks' => $totalClicks,
        ];
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = Str::random(6);
        } while (ShortLink::where('code', $code)->exists());

        return $code;
    }
}