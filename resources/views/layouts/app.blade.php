<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portofolio Sendi - XI PPLG 3')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(0,0,0,0.85) !important;
            backdrop-filter: blur(10px);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .progress {
            height: 10px;
            border-radius: 10px;
        }
        .progress-bar {
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        footer {
            background: rgba(0,0,0,0.85);
            margin-top: 50px;
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .timeline-item {
            border-left: 4px solid #667eea;
            transition: all 0.3s;
        }
        .timeline-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-code me-2"></i>Portofolio Sendi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}"><i class="fas fa-user"></i> About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('skills') }}"><i class="fas fa-code"></i> Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('experience') }}"><i class="fas fa-briefcase"></i> Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects') }}"><i class="fas fa-project-diagram"></i> Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}"><i class="fas fa-envelope"></i> Contact</a></li>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link text-warning" href="{{ route('admin.dashboard') }}"><i class="fas fa-cog"></i> Admin</a></li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link text-danger" style="text-decoration: none;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-key"></i> Login</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </main>

    <footer class="text-white text-center py-4">
        <div class="container">
            <p class="mb-0">
                &copy; 2025 Portofolio Sendi | 
                <i class="fas fa-school"></i> XI PPLG 3 | 
                <i class="fas fa-id-card"></i> Absen 30
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>