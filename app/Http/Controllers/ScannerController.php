<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ScannerService;

class ScannerController extends Controller
{
    protected $scanner;

    public function __construct(ScannerService $scanner)
    {
        $this->scanner = $scanner;
    }

    public function index()
    {
        return view('scanner.index');
    }

    public function scan(Request $request)
    {
        try {
            $request->validate([
                'url' => 'required|url|max:2048'
            ]);

            $url = $request->url;

            // إجراء الفحص
            $result = $this->scanner->scan($url);

            // التأكد من وجود المفاتيح الأساسية
            $result['is_safe'] = $result['is_safe'] ?? false;
            $result['score'] = $result['score'] ?? 0;
            $result['warnings'] = $result['warnings'] ?? [];
            $result['status'] = $result['status'] ?? 'غير معروف';
            $result['color'] = $result['color'] ?? '#6b7280';

            if (!isset($result['vulnerabilities'])) {
                $result['vulnerabilities'] = [
                    'safe' => $result['is_safe'],
                    'vulnerabilities' => []
                ];
            }

            return view('scanner.index', compact('url', 'result'));

        } catch (\Exception $e) {
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }
}
