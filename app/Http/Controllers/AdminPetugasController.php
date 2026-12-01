<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminPetugasController extends Controller
{
    // Menampilkan daftar teller
    public function index()
    {
        $petugas = Petugas::with('user')
            ->where('role', 'operator')
            ->orderBy('id_petugas', 'desc')
            ->paginate(10);

        return view('admin.petugas.index', compact('petugas'));
    }

    // Menambahkan akun teller
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username'),
            ],
            'password' => 'required|string|min:6',
        ]);

        DB::transaction(function () use ($validated) {

            // Buat akun login
            User::create([
                'username' => $validated['username'],
                'name' => $validated['nama_lengkap'],
                'password' => Hash::make($validated['password']),
                'role' => 'operator',
            ]);

            // Simpan identitas teller
            Petugas::create([
                'username' => $validated['username'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'kelas' => $validated['kelas'],
                'role' => 'operator',
                'status' => 'aktif',
            ]);
        });

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Akun teller berhasil ditambahkan.');
    }

    // Menampilkan halaman edit teller
    public function edit($id)
    {
        $petugas = Petugas::where('role', 'operator')
            ->findOrFail($id);

        return view('admin.petugas.edit', compact('petugas'));
    }

    // Memperbarui data teller
    public function update(Request $request, $id)
    {
        $petugas = Petugas::where('role', 'operator')
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore(
                    $petugas->username,
                    'username'
                ),
            ],
            'password' => 'nullable|string|min:6',
        ]);

        DB::transaction(function () use ($validated, $petugas) {

            $user = User::where('username', $petugas->username)
                ->firstOrFail();

            $dataUser = [
                'username' => $validated['username'],
                'name' => $validated['nama_lengkap'],
            ];

            if (!empty($validated['password'])) {
                $dataUser['password'] = Hash::make($validated['password']);
            }

            $user->update($dataUser);

            $petugas->update([
                'username' => $validated['username'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'kelas' => $validated['kelas'],
            ]);
        });

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Data teller berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan akun teller
    public function toggleStatus($id)
    {
        $petugas = Petugas::where('role', 'operator')
            ->findOrFail($id);

        // Admin tidak boleh menonaktifkan akun sendiri
        if (
            $petugas->username === auth()->user()->username &&
            $petugas->status === 'aktif'
        ) {
            return back()->with(
                'error',
                'Anda tidak dapat menonaktifkan akun sendiri.'
            );
        }

        // Tukar status akun
        $statusBaru = $petugas->status === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $petugas->update([
            'status' => $statusBaru,
        ]);

        $pesan = $statusBaru === 'aktif'
            ? 'Akun teller berhasil diaktifkan kembali.'
            : 'Akun teller berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.petugas.edit', $petugas->id_petugas)
            ->with('success', $pesan);
    }

    // Menonaktifkan akun teller melalui route lama
    public function destroy($id)
    {
        $petugas = Petugas::where('role', 'operator')
            ->findOrFail($id);

        if ($petugas->username === auth()->user()->username) {
            return back()->with(
                'error',
                'Anda tidak dapat menonaktifkan akun sendiri.'
            );
        }

        $petugas->update([
            'status' => 'nonaktif',
        ]);

        return redirect()
            ->route('admin.petugas.index')
            ->with('success', 'Akun teller berhasil dinonaktifkan.');
    }
}
