<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PhishGuardService;

class PhishGuardController extends Controller
{
    protected $phishGuardService;

    public function __construct(PhishGuardService $phishGuardService)
    {
        $this->phishGuardService = $phishGuardService;
    }

    public function index()
    {
        return view('phishguard.index');
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048'
        ]);

        $result = $this->phishGuardService->analyze($request->url);
        
        try {
            $googleResult = $this->phishGuardService->checkGoogleSafeBrowsing($request->url);
            $result['google_checked'] = true;
            $result['google_safe'] = $googleResult['is_safe'];
            $result['google_error'] = $googleResult['error'];
            
            if (!$googleResult['is_safe'] && !$googleResult['error']) {
                $result['is_safe'] = false;
                $result['status'] = '🚨 خطر (تم تأكيده من Google)';
                $result['color'] = 'red';
                $result['score'] = 0;
                $result['warnings'][] = '🚨 Google Safe Browsing أكد أن هذا الرابط خطير!';
            }
            
            if ($googleResult['is_safe'] && !$googleResult['error']) {
                $result['warnings'][] = '✅ Google Safe Browsing أكد أن الرابط آمن';
            }
        } catch (\Exception $e) {
            $result['google_error'] = $e->getMessage();
            $result['google_checked'] = false;
        }

        return view('phishguard.index', [
            'result' => $result,
            'url' => $request->url,
            'google_result' => $googleResult ?? null
        ]);
    }
}