<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // لو المستخدم مسجل دخول
        if (auth()->check()) {
            // لو Admin يروح للـ Dashboard
            if (auth()->user()->is_admin) {
                return view('dashboard.index');
            }
            // لو مستخدم عادي يروح للصفحة الرئيسية
            return view('dashboard.index');
        }
        
        // لو مش مسجل دخول يروح للصفحة الرئيسية
        return view('dashboard.index');
    }
}