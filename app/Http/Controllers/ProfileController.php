<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $totalOrders = \App\Models\Order::where('user_id', Auth::id())->count();
        $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
        $lastLogin = Auth::user()->last_login_at ?? Auth::user()->updated_at;


        return view('profile.profil', [
            'totalOrders' => $totalOrders,
            'cartCount' => $cartCount,
            'lastLogin' => $lastLogin,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|min:5|max:100',
            'email'  => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
