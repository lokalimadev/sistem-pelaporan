<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfilController extends Controller
{
    // 1. Menampilkan Halaman Profil
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // 2. Menyimpan Perubahan Data Diri (Nama, No. HP, & Foto Profil)
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:15|unique:users,phone_number,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'phone_number.unique' => 'Nomor WhatsApp ini sudah digunakan oleh akun lain.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG.',
            'avatar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $userUpdate = User::find($user->id);
        $userUpdate->name = $request->name;
        $userUpdate->phone_number = $request->phone_number;

        // Proses unggah foto profil (avatar)
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '_' . $avatar->getClientOriginalName();
            
            // Simpan gambar baru ke storage/app/public/avatars
            $avatar->storeAs('avatars', $avatarName, 'public');

            // Hapus gambar lama jika ada
            if ($userUpdate->avatar) {
                Storage::disk('public')->delete('avatars/' . $userUpdate->avatar);
            }

            $userUpdate->avatar = $avatarName;
        }

        $userUpdate->save();

        return back()->with('sukses', 'Data profil Anda berhasil diperbarui!');
    }

    // 3. Menyimpan Perubahan Kata Sandi
    public function updateSandi(Request $request)
    {
        // Validasi input sandi
        $request->validate([
            'sandi_lama' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.'
        ]);

        $user = User::find(Auth::id());

        // Cek apakah sandi lama yang diketikkan benar
        if (!Hash::check($request->sandi_lama, $user->password)) {
            return back()->withErrors(['sandi_lama' => 'Kata sandi lama yang Anda masukkan salah.']);
        }

        // Jika benar, ubah (enkripsi) dan simpan sandi baru
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('sukses_sandi', 'Keamanan akun: Kata sandi berhasil diubah!');
    }
}
