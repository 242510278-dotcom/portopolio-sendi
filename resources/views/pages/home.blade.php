@extends('layouts.app')

@section('title', 'Home - Sendi')

@section('content')
<div class="row align-items-center">
    <div class="col-md-6">
        <div class="card p-4">
            <div class="card-body text-center text-md-start">
                <h5 class="text-primary mb-3">
                    <i class="fas fa-hand-peace me-2"></i>HELLO, Welcome!
                </h5>
                <h1 class="display-4 fw-bold">
                    I'm <span class="text-primary">{{ $user->name ?? 'Sendi' }}</span>
                </h1>
                <p class="lead">{{ $user->short_bio ?? 'Web Developer & Student' }}</p>
                <hr>
                <a href="{{ route('about') }}" class="btn btn-primary">
                    <i class="fas fa-user me-2"></i>More About Me
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary ms-2">
                    <i class="fas fa-envelope me-2"></i>Contact Me
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 text-center mt-4 mt-md-0">
        <div class="card p-3">
            <img src="https://ui-avatars.com/api/?name={{ $user->name ?? 'Sendi' }}&background=667eea&color=fff&size=250&bold=true&rounded=true" 
                 class="img-fluid rounded-circle mx-auto d-block shadow-lg"
                 style="width: 250px; height: 250px; object-fit: cover; border: 5px solid white;"
                 alt="{{ $user->name ?? 'Sendi' }}">
            
            <div class="mt-3">
                <span class="badge bg-success px-3 py-2">
                    <i class="fas fa-check-circle me-1"></i>Available for Work
                </span>
            </div>
        </div>
    </div>
</div>
@endsection