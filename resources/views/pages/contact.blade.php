@extends('layouts.app')

@section('title', 'Contact - Sendi')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                <i class="fas fa-envelope text-primary"></i> Contact Me
            </h2>
            
            @auth
                @if(auth()->user()->isAdmin() || auth()->user()->username == 'sendi')
                <a href="{{ route('admin.contacts') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit me-1"></i> Manage Contacts
                </a>
                @endif
            @endauth
        </div>
        
        @php
            $contactsData = $contacts ?? collect([
                (object)['id' => 1, 'contact_type' => 'WhatsApp', 'contact_value' => '081953586929', 'is_public' => true],
                (object)['id' => 2, 'contact_type' => 'Email', 'contact_value' => 'sendi@example.com', 'is_public' => true],
                (object)['id' => 3, 'contact_type' => 'Instagram', 'contact_value' => '@sendi_dev', 'is_public' => true],
            ]);
        @endphp
        
        <div class="row">
            @foreach($contactsData as $contact)
                @if($contact->is_public)
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100 shadow-sm">
                        <div class="card-body">
                            @php
                                $icon = match($contact->contact_type) {
                                    'WhatsApp' => 'fab fa-whatsapp',
                                    'Email' => 'fas fa-envelope',
                                    'Instagram' => 'fab fa-instagram',
                                    'GitHub' => 'fab fa-github',
                                    'LinkedIn' => 'fab fa-linkedin',
                                    'Facebook' => 'fab fa-facebook',
                                    'Twitter' => 'fab fa-twitter',
                                    default => 'fas fa-link'
                                };
                                
                                $color = match($contact->contact_type) {
                                    'WhatsApp' => 'success',
                                    'Email' => 'danger',
                                    'Instagram' => 'warning',
                                    'GitHub' => 'dark',
                                    'LinkedIn' => 'primary',
                                    default => 'primary'
                                };
                                
                                $link = match($contact->contact_type) {
                                    'WhatsApp' => 'https://wa.me/' . $contact->contact_value,
                                    'Email' => 'mailto:' . $contact->contact_value,
                                    'Instagram' => 'https://instagram.com/' . ltrim($contact->contact_value, '@'),
                                    'GitHub' => 'https://github.com/' . $contact->contact_value,
                                    'LinkedIn' => 'https://linkedin.com/in/' . $contact->contact_value,
                                    default => '#'
                                };
                            @endphp
                            
                            <a href="{{ $link }}" target="_blank" class="text-decoration-none">
                                <i class="{{ $icon }} fa-4x mb-3 text-{{ $color }}"></i>
                                <h5>{{ $contact->contact_type }}</h5>
                                <p class="mb-0 text-dark">{{ $contact->contact_value }}</p>
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        
        <!-- Contact Form -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h4 class="mb-3">
                            <i class="fas fa-paper-plane text-primary me-2"></i>Send Me a Message
                        </h4>
                        
                        <form action="#" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" placeholder="Your Email" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <input type="text" class="form-control" placeholder="Subject">
                                </div>
                                <div class="col-12 mb-3">
                                    <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        @guest
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <a href="{{ route('login') }}" class="alert-link">Login sebagai admin</a> untuk mengedit informasi kontak.
        </div>
        @endguest
    </div>
</div>
@endsection