@extends('layouts.app')

@section('title', 'Manage Skills')

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-4">Manage Skills</h4>
        
        <!-- Form Tambah Skill -->
        <form method="POST" action="{{ route('admin.skills.store') }}" class="mb-4">
            @csrf
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="skill_name" class="form-control" placeholder="Skill Name" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="proficiency_level" class="form-control" placeholder="Level (0-100)" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="category" class="form-control" placeholder="Category" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Add Skill</button>
                </div>
            </div>
        </form>
        
        <!-- Tabel Skills -->
        <table class="table table-bordered">
            <thead>
                <tr><th>No</th><th>Skill Name</th><th>Level</th><th>Category</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach($skills as $key => $skill)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $skill->skill_name }}</td>
                    <td>{{ $skill->proficiency_level }}%</td>
                    <td>{{ $skill->category }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.skills.delete', $skill->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection