<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'bio'   => 'nullable|string',
        ]);

        Auth::user()->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'bio'   => $request->bio,
        ]);

        return back()->with('success', '✅ Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
            'new_password.min'       => 'Password minimal 6 karakter.',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak benar.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', '🔑 Password berhasil diubah!');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $nim  = Auth::user()->nim;
        $file = $request->file('photo');
        $name = 'profile_' . $nim . '_' . time() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads'), $name);

        $oldPhoto = Auth::user()->profile_picture;
        if ($oldPhoto && file_exists(public_path('uploads/' . $oldPhoto))) {
            unlink(public_path('uploads/' . $oldPhoto));
        }

        Auth::user()->update(['profile_picture' => $name]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui!',
                'photo_url' => asset('uploads/' . $name)
            ]);
        }

        return back()->with('success', '📷 Foto profil berhasil diperbarui!');
    }
}
