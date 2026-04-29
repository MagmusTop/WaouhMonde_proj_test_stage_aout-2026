<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //inscription
    public function showInscription()
    {
        return view('auth.inscription');
    }

    public function inscription(Request $request)
    {
        $validatedData = $request->validate([
            'profile_image' => 'nullable|image|max:2048',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/|regex:/[@$!%*?&]/',
        ]);
        if (empty($validatedData)) {
            return redirect()->back()->withErrors($validatedData);
        }

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
        ]);
        // Log the user in
        $path = $request->file('avatar')->store("avatars/{$user->id}", 'private');
        $image = Image::create([
            'filepath' => $path,
            'user_id' => $user->id,
        ]);
        Auth::login($user);

        return redirect()->route('index.show',$image);
    }
    //connexion
    public function showConnexion()
    {
        return view('auth.connexion');
    }
    public function connexion(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);

        if (Auth::attempt($validatedData)) {
            return redirect()->route('index.show');
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function deconnexion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('connexion.show');
    }

}
