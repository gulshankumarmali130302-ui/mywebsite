<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    // EDIT PAGE
    public function edit()
    {
        return view('admin.change-password.edit');
    }

    // UPDATE PASSWORD
    public function update(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // CHECK OLD PASSWORD
        if (!Hash::check($request->old_password, $user->password)) {

            return back()->with('error', 'Old password incorrect');
        }

        // UPDATE PASSWORD
        $user->password = Hash::make($request->new_password);

        $user->save();

        return back()->with('success', 'Password changed successfully');
    }
}