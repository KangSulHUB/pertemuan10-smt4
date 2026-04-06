@extends('layouts.app')

@section('content')
<div class="row mt-4 justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        
        <div class="card border-0 shadow-sm mb-5 rounded-4">
            <div class="card-header bg-white border-bottom pb-0 pt-4 px-4 text-center">
                <h3 class="mb-3 fw-bold text-primary">Edit Profil Data Diri</h3>
            </div>
            
            <div class="card-body p-4 p-md-5">
                
                <form action="{{ route('profile.store') }}" method="POST" enctype="multipart/form-data">
                    <!-- Sangat Penting: CSRF Token untuk melindungi dari serangan manipulasi form -->
                    @csrf
                    
                    <div class="mb-4">
                        <label for="nama" class="form-label fw-semibold text-dark">Nama Lengkap</label>
                        <input type="text" class="form-control form-control-lg bg-light @error('nama') is-invalid @enderror" id="nama" name="nama" placeholder="Masukkan nama Anda" value="{{ old('nama', $profile->nama ?? '') }}">
                        @error('nama')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nim" class="form-label fw-semibold text-dark">Nomor Induk Mahasiswa (NIM)</label>
                        <input type="text" class="form-control form-control-lg bg-light @error('nim') is-invalid @enderror" id="nim" name="nim" placeholder="Masukkan NIM Anda" value="{{ old('nim', $profile->nim ?? '') }}">
                        @error('nim')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold text-dark">Unggah Foto Profil</label>
                        
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <!-- Wadah Preview Gambar -->
                            <img id="preview-foto" 
                                 src="{{ isset($profile) && $profile->foto ? asset('storage/' . $profile->foto) : 'https://ui-avatars.com/api/?name=User&background=random' }}" 
                                 alt="Preview" 
                                 class="rounded-circle border border-2 shadow-sm" 
                                 style="width: 70px; height: 70px; object-fit: cover;">
                                 
                            <input class="form-control form-control-lg bg-light @error('foto') is-invalid @enderror" type="file" id="foto" name="foto" accept="image/*" onchange="previewImage()">
                        </div>

                        @error('foto')
                            <div class="invalid-feedback fw-bold d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text mt-1 text-muted fst-italic">Abaikan bila tidak ingin mengubah foto. Format: JPG/PNG, Maks: 2MB.</div>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold text-dark">Alamat Email</label>
                        <input type="email" class="form-control form-control-lg bg-light @error('email') is-invalid @enderror" id="email" name="email" placeholder="contoh@domain.com" value="{{ old('email', $profile->email ?? '') }}">
                        @error('email')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="alamat" class="form-label fw-semibold text-dark">Alamat Tempat Tinggal</label>
                        <textarea class="form-control bg-light @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap">{{ old('alamat', $profile->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="bio" class="form-label fw-semibold text-dark">Ringkasan Profil (Bio)</label>
                        <textarea class="form-control bg-light @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4" placeholder="Tuliskan tentang diri Anda">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('cv.profile') }}" class="btn btn-outline-secondary px-4 py-2 me-md-2">Batalkan</a>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold shadow-sm">Simpan Profil</button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<!-- SCRIPT KLASIK PREVIEW GAMBAR LOKAL -->
<script>
    function previewImage() {
        const fileInput = document.querySelector('#foto');
        const imgPreview = document.querySelector('#preview-foto');
        
        // Memastikan ada file yang dipilih
        if (fileInput.files && fileInput.files[0]) {
            const formDataReader = new FileReader();
            
            // Saat proses pembacaan file lokal selesai
            formDataReader.onload = function(e) {
                // Tembakkan hasil stream base64 lokal ke atribut src pada tag img
                imgPreview.src = e.target.result;
            }
            
            // Baca metadata file sebagai Data URL
            formDataReader.readAsDataURL(fileInput.files[0]);
        }
    }
</script>
@endsection
