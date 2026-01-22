<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'is_admin' => 'nullable|boolean',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'is_admin' => $request->has('is_admin') ? 1 : 0,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Felhasználó sikeresen létrehozva.');
    }

    public function show(User $user)
    {
        // Regisztrációk betöltése az eseményekkel
        $user->load(['registrations.event']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'is_admin' => 'nullable|boolean',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        // Jelszó frissítés csak ha meg van adva
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Admin jog frissítés (csak ha nem saját magát szerkeszti)
        if ($user->id !== Auth::id()) {
            $updateData['is_admin'] = $request->has('is_admin') ? 1 : 0;
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'Felhasználó sikeresen frissítve.');
    }

    public function destroy(User $user)
    {
        // Saját magát nem törölheti
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Saját fiókodat nem törölheted.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Felhasználó sikeresen törölve.');
    }
}