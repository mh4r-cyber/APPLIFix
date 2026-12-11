<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('admin.users.index', [
            'users' => User::where('role', User::ROLE_CUSTOMER)
                ->withCount('serviceRequests as requests_count')
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                }))
                ->orderBy('name')
                ->get(),
        ]);
    }
}
