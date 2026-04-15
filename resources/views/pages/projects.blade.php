@extends('layouts.app')

@section('title', 'Projects - Sendi')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-project-diagram text-primary"></i> My Projects
            </h2>
            
            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                <a href="{{ route('admin.projects') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Project
                </a>
                @endif
            @endauth
        </div>
        
        @php
            $projectsData = $projects ?? collect([
                (object)[
                    'id' => 1,
                    'project_title' => 'Aplikasi Kasir',
                    'project_type' => 'Web App',
                    'description' => 'Aplikasi kasir berbasis web dengan fitur laporan transaksi, manajemen stok, dan multi-user.',
                    'technologies' => 'PHP, CSS, JavaScript, MySQL',
                    'role' => 'Fullstack Developer',
                    'client_name' => 'Toko Maju Jaya',
                    'project_url' => '#',
                    'github_url' => '#',
                    'thumbnail' => null
                ]
            ]);
        @endphp
        
        <div class="row">
            @foreach($projectsData as $project)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;"
                         alt="{{ $project->project_title }}">
                    @else
                    <div class="bg-secondary text-white text-center py-5">
                        <i class="fas fa-image fa-3x"></i>
                        <p class="mt-2">No Image</p>
                    </div>
                    @endif
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->project_title }}</h5>
                        <span class="badge bg-primary mb-2">{{ $project->project_type }}</span>
                        <p class="card-text mt-2">{{ Str::limit($project->description, 100) }}</p>
                        
                        <div class="mt-3">
                            <strong>Technologies:</strong>
                            <div class="mt-1">
                                @foreach(explode(',', $project->technologies) as $tech)
                                    <span class="badge bg-secondary me-1">{{ trim($tech) }}</span>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mt-2">
                            <strong>Role:</strong> {{ $project->role }}
                        </div>
                        
                        @if($project->client_name)
                        <div class="mt-2">
                            <strong>Client:</strong> {{ $project->client_name }}
                        </div>
                        @endif
                    </div>
                    
                    @if($project->project_url || $project->github_url)
                    <div class="card-footer bg-transparent">
                        <div class="btn-group">
                            @if($project->project_url && $project->project_url != '#')
                            <a href="{{ $project->project_url }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-external-link-alt me-1"></i>Live Demo
                            </a>
                            @endif
                            @if($project->github_url && $project->github_url != '#')
                            <a href="{{ $project->github_url }}" target="_blank" class="btn btn-sm btn-dark">
                                <i class="fab fa-github me-1"></i>GitHub
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    @auth
                        @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                        <div class="card-footer">
                            <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="if(confirm('Yakin hapus project ini?')) 
                                    document.getElementById('delete-project-{{ $project->id }}').submit()">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                            <form id="delete-project-{{ $project->id }}" 
                                  method="POST" 
                                  action="{{ route('admin.projects.delete', $project->id) }}" 
                                  class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        
        @if($projectsData->isEmpty())
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Belum ada project. 
            @auth
                <a href="{{ route('admin.projects') }}">Tambahkan project sekarang!</a>
            @else
                <a href="{{ route('login') }}">Login sebagai admin</a> untuk menambah project.
            @endauth
        </div>
        @endif
        
        @guest
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <a href="{{ route('login') }}" class="alert-link">Login sebagai admin</a> untuk menambah/mengedit project.
        </div>
        @endguest
    </div>
</div>
@endsection