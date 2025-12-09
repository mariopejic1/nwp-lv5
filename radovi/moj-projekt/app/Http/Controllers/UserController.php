<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if(Auth::user()->role !== 'admin') {
            abort(403, 'Nemaš pristup.');
        }

        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        if(Auth::user()->role !== 'admin') {
            abort(403, 'Nemaš pristup.');
        }

        $request->validate([
            'role' => 'required|in:student,nastavnik'
        ]);

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Uloga promijenjena.');
    }
}
