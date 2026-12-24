<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => ['nullable', Password::default()],
        ]);

        Auth::user()->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->filled('password') ? $request->password : $user->password
        ]);

        return to_route("profile.edit")->with('success', "profile updated successfully!!");
    }


}
