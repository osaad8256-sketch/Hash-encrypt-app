<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ShortenerService;

class ShortenerController extends Controller
{
    protected $shortener;

    public function __construct(ShortenerService $shortener)
    {
        $this->shortener = $shortener;
    }

    public function index()
    {
        $links = $this->shortener->getAll();
        $stats = $this->shortener->getStats();

        return view('shortener.index', compact('links', 'stats'));
    }

    public function shorten(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048',
            'expiry_days' => 'nullable|integer|min:1|max:30',
        ]);

        try {
            $link = $this->shortener->shorten(
                $request->url,
                $request->expiry_days
            );

            return redirect()->route('shortener.index')
                ->with('success', '✅ تم اختصار الرابط: ' . route('shortener.redirect', $link->code));
        } catch (\Exception $e) {
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    public function redirect($code)
    {
        $link = $this->shortener->getByCode($code);

        if (!$link) {
            return abort(404, 'الرابط غير موجود');
        }

        if ($link->isExpired()) {
            $link->update(['is_active' => false]);
            return abort(410, 'انتهت صلاحية الرابط');
        }

        $this->shortener->incrementClicks($link);

        return redirect($link->original_url);
    }

    public function destroy($id)
    {
        $deleted = $this->shortener->delete($id);

        if ($deleted) {
            return redirect()->route('shortener.index')
                ->with('success', '✅ تم حذف الرابط المختصر');
        }

        return redirect()->route('shortener.index')
            ->with('error', '❌ حدث خطأ أثناء الحذف');
    }
}