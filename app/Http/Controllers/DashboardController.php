<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // get logged-in user

        return view('auth.dashboard');
    }

  // Update profile info
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048', // optional avatar
        ]);

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->name = $request->name;
        $user->save();

        return redirect('profile')->with('success', 'Your profile information was updated successfully.');
    }

    // Change password
    public function changePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);  

        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('profile')->with('success', 'Your password was changed successfully.');
    }

    // Update wallet address
    public function updateWallet(Request $request)
    {
    $request->validate([
    'wallet_address' => [
        'required',
        'string',
        'max:255',
        Rule::unique('users', 'wallet_address')->ignore(auth()->id()),
    ],
]);

    $user = auth()->user();

    $user->wallet_address = $request->wallet_address;
    $user->save();

    return redirect('profile')->with('success', 'Wallet address updated.');
    }

}
