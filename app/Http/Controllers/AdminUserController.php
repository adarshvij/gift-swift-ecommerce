<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index()
    {
        // Get all users ordered by creation date, latest first. Paginate for performance if needed later.
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Toggle the admin status of a user.
     */
    public function toggleAdmin(Request $request, User $user)
    {
        // Prevent an admin from accidentally removing their own admin privileges.
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot remove your own admin status.');
        }

        // Toggle the boolean value
        $user->is_admin = !$user->is_admin;
        $user->save();

        $action = $user->is_admin ? 'granted admin privileges' : 'removed from admin role';
        return redirect()->back()->with('success', "User {$user->name} has been {$action}.");
    }
}
