@extends('layouts.app')

@section('title', 'Skills - Sendi')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-code text-primary"></i> My Skills
            </h2>
            
            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                <a href="{{ route('admin.skills') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Manage Skills
                </a>
                @endif
            @endauth
        </div>
        
        @php
            $skillsData = $skills ?? collect([
                (object)['id' => 1, 'skill_name' => 'HTML', 'proficiency_level' => 50, 'category' => 'Frontend'],
                (object)['id' => 2, 'skill_name' => 'CSS', 'proficiency_level' => 50, 'category' => 'Frontend'],
                (object)['id' => 3, 'skill_name' => 'JavaScript', 'proficiency_level' => 50, 'category' => 'Frontend'],
                (object)['id' => 4, 'skill_name' => 'PHP', 'proficiency_level' => 50, 'category' => 'Backend'],
            ]);
            
            $groupedSkills = $skillsData->groupBy('category');
        @endphp
        
        @foreach($groupedSkills as $category => $categorySkills)
        <div class="mb-4">
            <h4 class="mb-3">
                <span class="badge bg-primary">{{ $category }}</span>
            </h4>
            <div class="row">
                @foreach($categorySkills as $skill)
                <div class="col-md-6 mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <strong>{{ $skill->skill_name }}</strong>
                        <span class="text-primary">{{ $skill->proficiency_level }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $skill->proficiency_level }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
        
        @guest
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <a href="{{ route('login') }}" class="alert-link">Login sebagai admin</a> untuk menambah/mengedit skills.
        </div>
        @endguest
    </div>
</div>
@endsection