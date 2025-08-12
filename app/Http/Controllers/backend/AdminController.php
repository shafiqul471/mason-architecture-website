<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return view('backend.index');
    }
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('backend.pages.admin-login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard')->with('message', 'Login  successfully!');
        } else {
            return redirect()->route('admin.login')->with('message1', 'Credential doesn,t match!');
        }
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }


    //profile page view
    public function edit()
    {
        $profile = Admin::first();
        return view('backend.profile.profile-update', compact('profile'));
    }

    //profile update
    public function update(Request $request)
    {
        $profile = Admin::first();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:8048',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('current_password') || $request->filled('new_password')) {

            if (!Hash::check($request->current_password, $profile->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $profile->password = Hash::make($request->new_password);
        }

        // Photo Upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $extension = $file->getClientOriginalExtension();
            $filename = 'admin_' . time() . '_' . uniqid() . '.' . $extension;
            $file->move(public_path('images/logo'), $filename);

            // Delete old photo
            if ($profile->photo && file_exists(public_path('images/logo/' . $profile->photo))) {
                unlink(public_path('images/logo/' . $profile->photo));
            }

            $profile->photo = $filename;
        }

        $profile->name = $request->name;
        $profile->email = $request->email;
        $profile->phone = $request->phone;
        $profile->save();

        return redirect()->back()->with('message', 'Profile updated successfully!');
    }
}
