<?php

namespace App\Http\Controllers;

use App\Support\AdminCredentials;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'user' => AdminCredentials::current()['user'] ?? '',
            'usesDefaults' => AdminCredentials::usesDefaults(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'user' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:10', 'max:200', 'confirmed'],
        ]);

        $currentUser = AdminCredentials::current()['user'] ?? '';
        if (! AdminCredentials::verify($currentUser, $data['current_password'])) {
            return back()->withInput($request->only('user'))
                ->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        AdminCredentials::save($data['user'], $data['password']);
        $request->session()->regenerate();

        return redirect()->route('admin.settings')->with('status', 'Identifiants mis à jour.');
    }
}
