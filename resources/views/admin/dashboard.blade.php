@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Welcome, Admin!</h5>
                <h3>{{ Auth::user()->name }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Total Skills</h5>
                <h3>{{ \App\Models\Skill::count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>Total Projects</h5>
                <h3>{{ \App\Models\Project::count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5>Total Users</h5>
                <h3>{{ \App\Models\User::count() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-code fa-3x text-primary"></i>
                <h5 class="mt-2">Manage Skills</h5>
                <a href="{{ route('admin.skills') }}" class="btn btn-sm btn-primary">Go</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-project-diagram fa-3x text-primary"></i>
                <h5 class="mt-2">Manage Projects</h5>
                <a href="{{ route('admin.projects') }}" class="btn btn-sm btn-primary">Go</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-briefcase fa-3x text-primary"></i>
                <h5 class="mt-2">Manage Experiences</h5>
                <a href="{{ route('admin.experiences') }}" class="btn btn-sm btn-primary">Go</a>
            </div>
        </div>
    </div>
</div>
@endsection