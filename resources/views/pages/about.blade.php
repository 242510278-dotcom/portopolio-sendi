@extends('layouts.app')

@section('title', 'About - Sendi')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <h2 class="text-center mb-4">
            <i class="fas fa-user-circle text-primary"></i> About Me
        </h2>
        
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="https://ui-avatars.com/api/?name={{ $user->name ?? 'Sendi' }}&background=667eea&color=fff&size=200&bold=true&rounded=true" 
                     class="img-fluid rounded-circle shadow-lg mb-3"
                     style="width: 180px; height: 180px; object-fit: cover; border: 3px solid #667eea;"
                     alt="{{ $user->name ?? 'Sendi' }}">
                
                @auth
                    @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                    <div class="mt-2">
                        <a href="{{ route('admin.about.edit') }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit me-1"></i> Edit Profile
                        </a>
                    </div>
                    @endif
                @endauth
            </div>
            
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user text-primary"></i> Nama Lengkap</h5>
                        <p class="fs-5">{{ $user->name ?? 'Sendi' }}</p>
                        
                        <h5 class="mt-3"><i class="fas fa-calendar text-primary"></i> Date of Birth</h5>
                        <p class="fs-5">{{ isset($about) && $about ? date('d F Y', strtotime($about->date_of_birth)) : '12 May 2008' }}</p>
                        
                        <h5 class="mt-3"><i class="fas fa-map-marker text-primary"></i> Location</h5>
                        <p class="fs-5">{{ $about->location ?? 'Batiatle, comenete' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-envelope text-primary"></i> Email</h5>
                        <p class="fs-5">{{ $user->email ?? 'sendi@example.com' }}</p>
                        
                        <h5 class="mt-3"><i class="fas fa-user-tag text-primary"></i> Username</h5>
                        <p class="fs-5">{{ $user->username ?? 'sendi' }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <h5><i class="fas fa-align-left text-primary"></i> Description</h5>
                <p class="lead">{{ $about->description ?? 'Saya adalah seorang pengembang web yang antusias dan selalu belajar hal baru.' }}</p>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <div class="card bg-info bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <h5><i class="fas fa-eye text-info"></i> Professional Vision</h5>
                        <p class="mb-0">{{ $about->professional_vision ?? 'Menjadi developer sukses yang bermanfaat bagi banyak orang' }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card bg-success bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <h5><i class="fas fa-bullseye text-success"></i> My Mission</h5>
                        <p class="mb-0">{{ $about->mission ?? 'Komitmen untuk terus belajar, berbagi kebaikan' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection