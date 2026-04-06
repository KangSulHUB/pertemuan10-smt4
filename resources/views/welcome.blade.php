@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="row mt-3 justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <strong>Pemberitahuan:</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
</div>
@endif

@if ($profile)
<div class="row mt-3 justify-content-center">
    <div class="col-12 col-xl-10">
        
        <!-- Header & Profil -->
        <div class="card border-0 shadow-sm mb-4 mb-md-5">
            <div class="card-body text-center p-3 p-md-5">
                <!-- Foto Bulat Tengah Layar -->
                <img src="{{ $profile->foto ? asset('storage/' . $profile->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($profile->nama) . '&background=random&size=150' }}" 
                     alt="Foto {{ $profile->nama }}" 
                     class="rounded-circle border border-3 border-primary shadow-sm mb-4" 
                     style="width: 150px; height: 150px; object-fit: cover;">
                
                <!-- Nama Lengkap & NIM -->
                <h1 class="display-6 fw-bolder text-dark mb-1">{{ $profile->nama }}</h1>
                <h2 class="h5 text-secondary mb-4">NIM: {{ $profile->nim }}</h2>
                
                <!-- Ringkasan Profil -->
                <p class="lead text-muted mb-4 mx-md-5">
                    {{ $profile->bio }}
                </p>
                
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary px-4 rounded-pill shadow-sm">
                        <i class="bi bi-pencil-square me-1"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Pengalaman Kerja -->
        <div class="mb-5">
            <h3 class="h4 border-bottom pb-2 mb-3 fw-bold text-dark">Pengalaman Kerja</h3>
            <div class="row g-3">
                @foreach($pengalaman_kerja as $pengalaman)
                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-3 p-md-4">
                            <h4 class="h5 card-title fw-bold text-primary">{{ $pengalaman['posisi'] }}</h4>
                            <h5 class="card-subtitle mb-2 text-dark">{{ $pengalaman['perusahaan'] }}</h5>
                            <span class="badge bg-light border text-dark mb-3">
                                <i class="bi bi-calendar"></i> {{ $pengalaman['durasi'] }}
                            </span>
                            <p class="card-text text-muted mb-0">{{ $pengalaman['deskripsi'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-4 text-end">
                <a href="{{ route('portofolio.show', 'web-design') }}" class="btn btn-outline-primary shadow-sm">
                    Lihat Proyek Web Design &rarr;
                </a>
            </div>
        </div>

        <!-- Pendidikan -->
        <div class="mb-5">
            <h3 class="h4 border-bottom pb-2 mb-3 fw-bold text-dark">Pendidikan</h3>
            <div class="row g-3">
                @foreach($pendidikan as $item_pendidikan)
                <div class="col-12 col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-3 p-md-4">
                            <h4 class="h5 card-title fw-bold text-success">{{ $item_pendidikan['institusi'] }}</h4>
                            <h5 class="card-subtitle mb-2 text-dark">{{ $item_pendidikan['gelar'] }}</h5>
                            <span class="badge bg-light border text-dark">
                                <i class="bi bi-clock"></i> {{ $item_pendidikan['tahun'] }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@else
<div class="text-center mt-5">
    <h3 class="text-danger">Aduh! Profil Belum Tersedia.</h3>
    <p class="text-muted">Data spesifik belum ada di dalam database.</p>
</div>
@endif
@endsection
