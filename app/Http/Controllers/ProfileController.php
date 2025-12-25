<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Skill; // Pastikan model Skill diimport

class ProfileController extends Controller
{
    /**
     * GET: Menampilkan Profil User beserta Skill
     */
    public function show(Request $request)
    {
        // Ambil user yang sedang login beserta data skills
        $user = $request->user()->load('skills');

        // Format respon agar URL file lengkap dan siap pakai di Frontend
        return response()->json([
            'message' => 'Data profil berhasil diambil',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'job_title' => $user->job_title,
                'bio' => $user->bio,
                // Generate URL lengkap untuk gambar
                'avatar_url' => $user->avatar ? url('storage/' . $user->avatar) : null,
                // Generate URL lengkap untuk resume
                'resume_url' => $user->resume ? url('storage/' . $user->resume) : null,
                'resume_filename' => $user->resume ? basename($user->resume) : null,
                'skills' => $user->skills
            ]
        ]);
    }

    /**
     * POST: Update Profil (Bio, Job, Avatar, Resume)
     */
public function update(Request $request)
    {
        $user = $request->user();

        // 1. Validasi Input
        $request->validate([
            'name'      => 'nullable|string|max:255',
            // PENTING: Validasi unique email mengecualikan ID user saat ini
            // Format: unique:nama_tabel,nama_kolom,id_yang_dikecualikan
            'email'     => 'nullable|email|unique:users,email,' . $user->id, 
            
            'job_title' => 'nullable|string|max:100',
            'bio'       => 'nullable|string',
            'avatar'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume'    => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // 2. Logic Update Data Text (Name, Email, Job, Bio)
        // Kita gunakan if($request->has(...)) agar jika field tidak dikirim, data lama tidak hilang/kosong
        if ($request->has('name'))      $user->name = $request->name;
        if ($request->has('email'))     $user->email = $request->email;
        if ($request->has('job_title')) $user->job_title = $request->job_title;
        if ($request->has('bio'))       $user->bio = $request->bio;

        // 3. Logic Upload Avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        // 4. Logic Upload Resume
        if ($request->hasFile('resume')) {
            if ($user->resume && Storage::disk('public')->exists($user->resume)) {
                Storage::disk('public')->delete($user->resume);
            }
            $user->resume = $request->file('resume')->store('resumes', 'public');
        }
        
        // Simpan semua perubahan
        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'data' => [
                'id'        => $user->id,
                'name'      => $user->name,   // <-- Data baru
                'email'     => $user->email,  // <-- Data baru
                'job_title' => $user->job_title,
                'bio'       => $user->bio,
                'avatar_url'=> $user->avatar ? url('storage/' . $user->avatar) : null,
                'resume_url'=> $user->resume ? url('storage/' . $user->resume) : null,
            ]
        ]);
    }

    public function destroyAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }   

        $user->avatar = null;
        $user->save();

        return response()->json(['message' => 'Avatar berhasil dihapus']);
    }

    public function destroyResume(Request $request)
    {
        $user = $request->user();

        if ($user->resume && Storage::disk('public')->exists($user->resume)) {
            Storage::disk('public')->delete($user->resume);
        }   

        $user->resume = null;
        $user->save();

        return response()->json(['message' => 'Resume berhasil dihapus']);
    }

    /**
     * POST: Tambah Skill Baru
     */
    public function storeSkill(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:50',
            'percentage' => 'required|integer|min:0|max:100',
        ]);

        // Create skill via relasi user
        $skill = $request->user()->skills()->create([
            'name'       => $request->name,
            'percentage' => $request->percentage
        ]);

        return response()->json([
            'message' => 'Skill berhasil ditambahkan',
            'data'    => $skill
        ], 201);
    }

    

    /**
     * DELETE: Hapus Skill
     */
    public function destroySkill(Request $request, $id)
    {
        // Cari skill milik user yang login (Security check)
        $skill = $request->user()->skills()->where('id', $id)->first();

        if (!$skill) {
            return response()->json(['message' => 'Skill tidak ditemukan atau bukan milik Anda'], 404);
        }

        $skill->delete();

        return response()->json(['message' => 'Skill berhasil dihapus']);
    }
}