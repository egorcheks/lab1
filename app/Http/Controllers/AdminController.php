<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Text;
use App\Models\Role;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get(); 
        $texts = Text::with(['user', 'category'])->latest()->get(); 
        $roles = Role::all(); 
        return view('components.admin', compact('users', 'texts', 'roles'));
    }
    public function updateRole(Request $request, User $user)
    {
        $request->validate(['role_id' => 'required|exists:roles,id']);
        $user->update(['role_id' => $request->role_id]);
        return back()->with('success', 'Роль пользователя обновлена!');
    }

    public function deleteText(Text $text)
    {
        $text->delete();
        return back()->with('success', 'Статья удалена!');
    }
}