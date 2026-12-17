<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($x) => $x->where('name', 'like', '%'.$request->q.'%')->orWhere('email', 'like', '%'.$request->q.'%')))
            ->when(in_array($request->role, ['admin', 'user']), fn ($q) => $q->where('role', $request->role))
            ->orderByDesc('role')->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'admins' => User::where('role', 'admin')->count(), 'total' => User::count()]);
    }

    /** Promove a administrador ou volta a torcedor. O campo role nunca é preenchido por formulário público. */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(['admin', 'user'])]]);

        abort_if($user->is($request->user()), 403, 'Você não pode alterar o seu próprio perfil.');
        abort_if($data['role'] === 'user' && $user->isAdmin() && User::where('role', 'admin')->count() <= 1, 422, 'O sistema precisa de ao menos um administrador.');

        $user->role = $data['role'];
        $user->save();

        return back()->with('success', $user->name.' agora é '.($user->isAdmin() ? 'Administrador' : 'Torcedor (somente consulta)').'.');
    }
}
