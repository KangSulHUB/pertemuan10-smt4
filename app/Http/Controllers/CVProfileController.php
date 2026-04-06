<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CVProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data pertama dari tabel profiles
        $dbProfile = \App\Models\Profile::first();

        // Jika kosong, secara otomatis buat 1 data dummy (Fallback)
        if (!$dbProfile) {
            $dbProfile = \App\Models\Profile::create([
                'nama' => 'Sultan Maulana Prayoga',
                'nim' => '43240439',
                'alamat' => 'Cirebon, Jawa Barat',
                'email' => 'sultan@example.com',
                'bio' => 'Mahasiswa Sistem Informasi yang antusias dengan pengembangan perangkat lunak, khususnya desain antarmuka pengguna responsif (UI/UX) dan pengembangan web framework Laravel.'
            ]);
        }

        $pengalaman_kerja = [
            [
                'posisi' => 'Asisten Laboratorium Komputer',
                'perusahaan' => 'Fakultas Ilmu Komputer',
                'durasi' => 'Agu 2024 - Sekarang',
                'deskripsi' => 'Membantu mahasiswa lain dalam praktikum pemrograman dasar dan memelihara infrastruktur komputer lab.'
            ],
            [
                'posisi' => 'Freelance Web Designer',
                'perusahaan' => 'Self Employed',
                'durasi' => 'Jan 2023 - Jul 2024',
                'deskripsi' => 'Mendesain prototipe antarmuka website untuk UMKM lokal di sekitar daerah domisili menggunakan Figma dan Bootstrap.'
            ]
        ];

        $pendidikan = [
            [
                'institusi' => 'STIMIK IKMI Cirebon',
                'gelar' => 'S1 Sistem Informasi',
                'tahun' => '2024 - 2028'
            ],
            [
                'institusi' => 'SMKN 8 KUNINGAN',
                'gelar' => 'Teknik Otomotif',
                'tahun' => '2020 - 2022'
            ]
        ];

        return view('welcome', [
            'profile' => $dbProfile,
            'pengalaman_kerja' => $pengalaman_kerja,
            'pendidikan' => $pendidikan
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Memproses penyimpanan / update data dari form
     */
    public function store(Request $request)
    {
        // 1. Validasi Input & Validasi Gambar
        $validatedData = $request->validate([
            'nama'   => 'required',
            'nim'    => 'required',
            'email'  => 'required|email',
            'alamat' => 'nullable',
            'bio'    => 'nullable',
            'foto'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'nama.required' => 'Nama sama sekali tidak boleh dikosongkan.',
            'nim.required'  => 'NIM wajib diisi.',
            'email.required'=> 'Alamat email wajib diisi.',
            'email.email'   => 'Format penulisan email tidak valid.',
            'foto.image'    => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus JPEG, JPG, atau PNG.',
            'foto.max'      => 'Ukuran gambar maksimal 2MB (2048 KB).'
        ]);

        // 2. Ambil data profil lama jika ada
        $profile = \App\Models\Profile::first();
        $id = $profile ? $profile->id : 1;

        // 3. Logika Pemrosesan Upload Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage public jika profil ini sudah punya foto
            if ($profile && $profile->foto && \Storage::disk('public')->exists($profile->foto)) {
                \Storage::disk('public')->delete($profile->foto);
            }
            
            // Simpan foto baru ke folder storage/app/public/photos
            $fotoPath = $request->file('foto')->store('photos', 'public');
            
            // Inject string file path (contoh: 'photos/namaacak.jpg') ke dalam array tervalidasi agar masuk database
            $validatedData['foto'] = $fotoPath;
        }

        // 4. Update eksekusi database
        \App\Models\Profile::updateOrCreate(
            ['id' => $id],
            $validatedData
        );

        // 5. Arahkan kembali ke halaman awal disertai pesan sukses
        return redirect()->route('cv.profile')->with('success', 'Profil dan Foto berhasil diperbarui!');
    }

    /**
     * Display the specific portofolio.
     */
    public function showPortofolio(string $slug)
    {
        if ($slug === 'web-design') {
            $data = [
                'title' => 'Web Design Project',
                'description' => 'Ini adalah deskripsi proyek desain web yang pernah saya buat. Fokus utama pengembangan ini terletak pada pembuatan antarmuka (UI) yang mobile-first, load cepat, dan memiliki interaksi elemen yang halus menggunakan Bootstrap 5.'
            ];
            return view('portofoliodetail', compact('data'));
        }

        abort(404, 'Proyek tidak ditemukan');
    }

    /**
     * Menampilkan form edit profil
     */
    public function edit()
    {
        // Lempar data profil saat ini (jika ada) ke dalam form view
        $profile = \App\Models\Profile::first();
        return view('profile-edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
