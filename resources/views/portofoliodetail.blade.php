@extends('layouts.app')

@section('content')
<div class="row justify-content-center pt-3">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 mb-4 pb-2">
            <div class="card-body">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('cv.profile') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Portofolio</li>
                    </ol>
                </nav>
                
                <h2 class="card-title fw-bold text-primary mt-4 mb-3">{{ $data['title'] ?? 'Detail Portofolio' }}</h2>
                <span class="badge bg-success mb-3">UI/UX Design</span>
                <span class="badge bg-info mb-3">Bootstrap 5</span>
                
                <p class="card-text text-secondary mt-2" style="line-height: 1.7;">
                    {{ $data['description'] ?? 'Deskripsi tidak tersedia.' }}
                </p>
                
                <hr class="mt-4 mb-4">
                
                <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
