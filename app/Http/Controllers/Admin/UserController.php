<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $users = User::with('roles', 'permissions')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    // ===== عرض بيانات مستخدم =====
    public function show($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::with('roles', 'permissions', 'passwords', 'sharedFiles', 'breachChecks')->findOrFail($id);

        // إحصائيات المستخدم
        $stats = [
            'total_passwords' => $user->passwords->count(),
            'total_files' => $user->sharedFiles->count(),
            'total_breaches' => $user->breachChecks->count(),
            'total_downloads' => $user->sharedFiles->sum('downloads_count'),
            'total_views' => $user->sharedFiles->sum('views_count'),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::with('roles', 'permissions')->findOrFail($id);
        $roles = Role::all();
        $permissions = Permission::all();
        return view('admin.users.edit', compact('user', 'roles', 'permissions'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'role' => 'nullable|exists:roles,id',
            'permissions' => 'array',
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'is_active' => $request->has('is_active'),
            'is_admin' => $request->has('is_admin'),
        ]);

        if ($request->role) {
            $user->roles()->sync([$request->role]);
        } else {
            $user->roles()->detach();
        }

        if ($request->has('permissions')) {
            $user->permissions()->sync($request->permissions);
        } else {
            $user->permissions()->detach();
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'تحديث مستخدم: ' . $user->name,
            'details' => [
                'user_id' => $user->id,
                'role' => $request->role,
                'is_admin' => $request->has('is_admin'),
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')->with('success', '✅ تم تحديث المستخدم بنجاح');
    }

    public function destroy($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::findOrFail($id);
        if ($user->is_admin) {
            return back()->with('error', '❌ لا يمكن حذف مدير النظام');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', '✅ تم حذف المستخدم بنجاح');
    }

    public function ban($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::findOrFail($id);
        $user->update(['banned_until' => now()->addDays(7)]);
        return back()->with('success', '✅ تم حظر المستخدم لمدة 7 أيام');
    }

    public function unban($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $user = User::findOrFail($id);
        $user->update(['banned_until' => null]);
        return back()->with('success', '✅ تم إلغاء حظر المستخدم');
    }
}
