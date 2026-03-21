<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of users for current business.
     * Only accessible by admin.
     */
    public function index()
    {
        $businessId = auth()->user()->business_id;

        // Get users for current business only
        $users = User::where('business_id', $businessId)
            ->latest()
            ->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     * Only accessible by admin.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user.
     * Only accessible by admin.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,cashier'],
        ]);

        // Create user with current business_id
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'business_id' => auth()->user()->business_id,
            'role' => $request->role,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified user.
     * Only accessible by admin.
     */
    public function edit(User $user)
    {
        // Ensure user belongs to current business
        if ($user->business_id !== auth()->user()->business_id) {
            abort(403, 'Cannot edit user from another business.');
        }

        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     * Only accessible by admin.
     */
    public function update(Request $request, User $user)
    {
        // Ensure user belongs to current business
        if ($user->business_id !== auth()->user()->business_id) {
            abort(403, 'Cannot update user from another business.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,cashier'],
        ]);

        // Update user
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified user.
     * Only accessible by admin.
     */
    public function destroy(User $user)
    {
        // Ensure user belongs to current business
        if ($user->business_id !== auth()->user()->business_id) {
            abort(403, 'Cannot delete user from another business.');
        }

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
