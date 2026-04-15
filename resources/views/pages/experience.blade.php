@extends('layouts.app')

@section('title', 'Experience - Sendi')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-briefcase text-primary"></i> Work Experience
            </h2>
            
            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                <a href="{{ route('admin.experiences') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Manage Experience
                </a>
                @endif
            @endauth
        </div>
        
        @php
            $experiencesData = $experiences ?? collect([
                (object)[
                    'id' => 1,
                    'position_title' => 'Web Developer',
                    'organization_name' => 'PT Tech Solution',
                    'start_date' => '2023-01-01',
                    'end_date' => null,
                    'is_current' => true,
                    'description' => 'Mengembangkan aplikasi web perusahaan dan mengelola database server.'
                ],
                (object)[
                    'id' => 2,
                    'position_title' => 'Intern Developer',
                    'organization_name' => 'Startup Digital',
                    'start_date' => '2021-01-01',
                    'end_date' => '2023-12-31',
                    'is_current' => false,
                    'description' => 'Magang sebagai developer junior, belajar membuat website dan aplikasi sederhana.'
                ]
            ]);
        @endphp
        
        @foreach($experiencesData as $exp)
        <div class="timeline-item mb-4 p-3 border rounded">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="mb-0">{{ $exp->position_title }}</h4>
                @if($exp->is_current)
                    <span class="badge bg-success">
                        <i class="fas fa-clock me-1"></i>Current
                    </span>
                @endif
            </div>
            <h6 class="text-primary mt-2">
                <i class="fas fa-building me-1"></i> {{ $exp->organization_name }}
            </h6>
            <p class="text-muted">
                <i class="far fa-calendar-alt me-2"></i>
                {{ date('M Y', strtotime($exp->start_date)) }} - 
                {{ $exp->is_current ? 'Present' : date('M Y', strtotime($exp->end_date)) }}
            </p>
            <p class="mb-0">{{ $exp->description }}</p>
        </div>
        @endforeach
        
        @guest
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <a href="{{ route('login') }}" class="alert-link">Login sebagai admin</a> untuk menambah/mengedit pengalaman kerja.
        </div>
        @endguest
    </div>
</div>
@endsection