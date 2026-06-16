<?php

namespace App\Http\Controllers;

use App\Models\UserAccount;
use App\Support\PhoneNumberValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $user = UserAccount::with('role')->findOrFail(session('id_user'));

        return view('profil.show', compact('user'));
    }

    public function edit()
    {
        $user = UserAccount::with('role')->findOrFail(session('id_user'));

        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = UserAccount::findOrFail(session('id_user'));

        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => PhoneNumberValidation::rules(),
            'alamat' => 'nullable|string',
        ], array_merge([
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
        ], PhoneNumberValidation::messages()));

        $user->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        session([
            'nama' => $user->nama,
        ]);

        return redirect()->route('profil.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function editPassword()
    {
        return view('profil.password');
    }

    public function updatePassword(Request $request)
    {
        $user = UserAccount::findOrFail(session('id_user'));

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('profil.show')
            ->with('success', 'Password berhasil diperbarui.');
    }
}