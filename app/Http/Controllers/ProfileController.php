<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    /**
     * Menampilkan form untuk membuat atau mengedit profile.
     */
    public function edit(Request $request)
    {
        $user = $request->user(); 

        $profile = $user->profile; 

        return view('profile.edit', compact('profile', 'user'));
    }

    /**
     * Menyimpan atau mengupdate profile.
     */
    public function update(Request $request)
    {
        $request->validate([
            'age' => 'nullable|integer|min:1',
            'biodata' => 'nullable|string|max:255',
        ]);
        
        // Update data Profile (Update/Create jika belum ada)
        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'age' => $request->age,
                'biodata' => $request->biodata,
            ]
        );

        // Update nama user (opsional, tapi bagus untuk konsistensi)
        $request->user()->update([
            'name' => $request->name,
        ]);


        return Redirect::route('profile.edit')->with('success', 'Profile berhasil diperbarui.');
    }

    /**
     * Menghapus akun user. (Tidak wajib untuk project ini, tapi kita biarkan saja)
     */
    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}