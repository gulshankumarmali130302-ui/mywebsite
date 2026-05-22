<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PROFILE LIST PAGE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.profile.index', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PAGE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.profile.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE NEW PROFILE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
             
            'image'    => 'required',
        ]);

        $imageName = null;

        // IMAGE UPLOAD
        if($request->hasFile('image'))
        {
            $image = $request->file('image');

            $imageName = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/profile'), $imageName);
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'image'    => $imageName,
        ]);

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile Created Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PAGE
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.profile.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'image' => 'nullable',
        ]);

        // IMAGE UPLOAD
        if($request->hasFile('image'))
        {
            // OLD IMAGE DELETE
            if($user->image && file_exists(public_path('uploads/profile/'.$user->image)))
            {
                unlink(public_path('uploads/profile/'.$user->image));
            }

            $image = $request->file('image');

            $imageName = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/profile'), $imageName);

            $user->image = $imageName;
        }

        $user->name  = $request->name;
        $user->email = $request->email;

        $user->save();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile Updated Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PROFILE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // IMAGE DELETE
        if($user->image && file_exists(public_path('uploads/profile/'.$user->image)))
        {
            unlink(public_path('uploads/profile/'.$user->image));
        }

        $user->delete();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile Deleted Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | CHANGE PASSWORD PAGE
    |--------------------------------------------------------------------------
    */
    public function changePassword()
    {
        return view('admin.change-password.edit');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password'     => 'required',
            'new_password'     => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = Auth::user();

        // CHECK OLD PASSWORD
        if(!Hash::check($request->old_password, $user->password))
        {
            return back()->with('error', 'Old Password Wrong');
        }

        // UPDATE PASSWORD
        $user->password = Hash::make($request->new_password);

        $user->save();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Password Changed Successfully');
    }
}