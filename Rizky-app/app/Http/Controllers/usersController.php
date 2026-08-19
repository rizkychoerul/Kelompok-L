<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;

class usersController extends Controller
{
    public function user(Request $request)
    {
        $search = $request->input('search');
        $data = User::where('name', 'like', "%$search%")->get();
        return view('users', [
            'title' => 'Users',
            'users' => $data
        ]);
    }

    public function create()
    {
        return view('create-user', [
            'title' => 'Create',
        ]);
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user');

        event(new Registered($user));

        // Auth::login($user);

        return redirect()->route('Pengguna');
    }

    public function edituser(string $id)
    {
        $edituser = User::find($id);
        return view('edit-user', [
            'title' => 'Edit',
            'edituser' => $edituser
        ]);
    }

    public function updateuser(Request $request, string $id): RedirectResponse
    {
        $user = User::find($id);

        $validated = $request->validate([
            'username' => 'required', 'string', 'max:255',
            'name' => 'required', 'string', 'max:255',
            'email' => 'required', 'email', 'max:255', 'unique:users,email',
        ]);

        $user->update($validated);

        return redirect()->route('Pengguna');
    }

    public function deleteuser(string $id)
    {
        $hapusposter = User::find($id);
        $hapusposter->delete();

        return redirect()->route('Pengguna');
    }
}
