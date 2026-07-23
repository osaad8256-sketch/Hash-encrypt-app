<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VaultCheckService;

class VaultCheckController extends Controller
{
    protected $vaultCheckService;

    public function __construct(VaultCheckService $vaultCheckService)
    {
        $this->vaultCheckService = $vaultCheckService;
    }

    public function index()
    {
        $stats = $this->vaultCheckService->getStats();
        return view('vaultcheck.index', compact('stats'));
    }

    public function check(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255'
        ]);

        $result = $this->vaultCheckService->checkEmail($request->email);

        return view('vaultcheck.index', [
            'result' => $result,
            'email' => $request->email,
            'stats' => $this->vaultCheckService->getStats()
        ]);
    }

    public function history()
    {
        $history = $this->vaultCheckService->getHistory();
        return view('vaultcheck.history', compact('history'));
    }
}
