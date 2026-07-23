<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PassGuardService;

class PassGuardController extends Controller
{
    protected $passGuardService;

    public function __construct(PassGuardService $passGuardService)
    {
        $this->passGuardService = $passGuardService;
    }

    public function index()
    {
        return view('passguard.index');
    }

    public function check(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:1'
        ]);

        $result = $this->passGuardService->check($request->password);

        return view('passguard.index', [
            'result' => $result,
            'password' => $request->password
        ]);
    }
}
