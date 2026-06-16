<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\UserAccount;
use App\Support\PhoneNumberValidation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = UserAccount::with('role');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('id_role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status_akun', $request->status);
        }

        if ($request->sort === 'terlama') {
            $query->oldest('created_at');
        } elseif ($request->sort === 'nama_az') {
            $query->orderBy('nama', 'asc');
        } elseif ($request->sort === 'nama_za') {
            $query->orderBy('nama', 'desc');
        } else {
            $query->latest('created_at');
        }

        $perPage = $request->input('per_page', 10);

        if (!in_array($perPage, [10, 20, 50, 100])) {
            $perPage = 10;
        }

        $pengguna = $query->paginate($perPage)->withQueryString();
        $roles = Role::orderBy('nama_role')->get();

        $roleAdmin = Role::where('nama_role', 'Pengurus Sekretariat')->first();
        $jumlahAdminAktif = $roleAdmin
            ? UserAccount::where('id_role', $roleAdmin->id_role)
                ->where('status_akun', 'aktif')
                ->count()
            : 0;

        return view('pengguna.index', compact('pengguna', 'roles', 'perPage', 'jumlahAdminAktif'));
    }

    public function create()
    {
        $roles = Role::orderBy('nama_role')->get();

        return view('pengguna.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_role' => 'required|exists:tbl_role,id_role',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:125|unique:tbl_user,email',
            'password' => 'required|string|min:6',
            'no_hp' => PhoneNumberValidation::rules(),
            'alamat' => 'nullable|string',
            'status_akun' => 'required|in:aktif,tidak aktif',
        ], PhoneNumberValidation::messages());

        UserAccount::create([
            'id_role' => $request->id_role,
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_akun' => $request->status_akun,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = UserAccount::findOrFail($id);
        $roles = Role::orderBy('nama_role')->get();

        return view('pengguna.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = UserAccount::findOrFail($id);

        $request->validate([
            'id_role' => 'required|exists:tbl_role,id_role',
            'nama' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:125',
                Rule::unique('tbl_user', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'password' => 'nullable|string|min:6',
            'no_hp' => PhoneNumberValidation::rules(),
            'alamat' => 'nullable|string',
            'status_akun' => 'required|in:aktif,tidak aktif',
        ], PhoneNumberValidation::messages());

        if ($user->id_user == session('id_user') && $request->status_akun === 'tidak aktif') {
            return redirect()->route('pengguna.edit', $id)
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $roleAdmin = Role::where('nama_role', 'Pengurus Sekretariat')->first();
        if ($roleAdmin && $user->id_role == $roleAdmin->id_role && $request->status_akun === 'tidak aktif') {
            $jumlahAdminAktif = UserAccount::where('id_role', $roleAdmin->id_role)
                ->where('status_akun', 'aktif')
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return redirect()->route('pengguna.edit', $id)
                    ->with('error', 'Tidak dapat menonaktifkan akun ini karena merupakan satu-satunya Pengurus Sekretariat yang masih aktif.');
            }
        }

        $data = [
            'id_role' => $request->id_role,
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_akun' => $request->status_akun,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function nonaktifkan($id)
    {
        $user = UserAccount::findOrFail($id);

        if ($user->id_user == session('id_user')) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $roleAdmin = Role::where('nama_role', 'Pengurus Sekretariat')->first();
        if ($roleAdmin && $user->id_role == $roleAdmin->id_role) {
            $jumlahAdminAktif = UserAccount::where('id_role', $roleAdmin->id_role)
                ->where('status_akun', 'aktif')
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return redirect()->route('pengguna.index')
                    ->with('error', 'Tidak dapat menonaktifkan akun ini karena merupakan satu-satunya Pengurus Sekretariat yang masih aktif.');
            }
        }

        $user->update([
            'status_akun' => 'tidak aktif',
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Akun pengguna berhasil dinonaktifkan.');
    }
}