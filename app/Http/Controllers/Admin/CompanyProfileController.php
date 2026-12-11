<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_usaha'      => 'required|string|max:255',
            'tagline'         => 'nullable|string|max:255',
            'deskripsi'       => 'required|string|min:20',
            'visi'            => 'nullable|string',
            'misi'            => 'nullable|string',
            'alamat'          => 'required|string|max:255',
            'telepon'         => ['required', 'regex:/^[0-9+\-\s]{8,30}$/'],
            'email'           => 'required|email|max:255',
            'jam_operasional' => 'nullable|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'email'         => 'Format email tidak valid.',
            'min'           => ':attribute minimal :min karakter.',
            'max'           => ':attribute terlalu panjang (maks :max).',
            'telepon.regex' => 'Telepon hanya boleh angka, spasi, + dan - (8-30 karakter).',
        ];
    }

    public function index()
    {
        return view('admin.profiles.index', ['profiles' => CompanyProfile::latest()->get()]);
    }

    public function create()
    {
        return view('admin.profiles.form', ['profile' => new CompanyProfile()]);
    }

    public function store(Request $request)
    {
        CompanyProfile::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profile)
    {
        return view('admin.profiles.form', compact('profile'));
    }

    public function update(Request $request, CompanyProfile $profile)
    {
        $profile->update($request->validate($this->rules(), $this->messages()));

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $profile)
    {
        $profile->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
