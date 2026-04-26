<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function toggle(User $user)
    {
        // Ma tqderch tdisable compte dyalek
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }
        $user->update(['active' => !$user->active]);
        return back()->with('success', 'Statut modifié avec succès.');
    }
}