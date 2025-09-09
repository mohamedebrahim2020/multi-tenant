<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'tenant' => 'required|string|alpha_dash|unique:tenants,id',
        ]);

        // 1. Create central user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 2. Create Tenant with its own DB & domain
        $tenant = Tenant::create([
            'id' => $request->tenant, // will be DB name also
        ]);

        $tenant->domains()->create([
            'domain' => 'tenant' . $request->tenant . '.localhost', // use custom domain in prod
        ]);

        // 3. Run tenant migrations automatically
        $tenant->run(function () use ($user, $request) {
            // Create tenant user inside tenant DB
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);
        });

        // 4. Redirect user to their tenant domain
        return redirect()->away('http://' . 'tenant' . $request->tenant . '.localhost');
    }
}
