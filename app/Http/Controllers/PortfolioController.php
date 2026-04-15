<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = User::with(['about', 'skills', 'experiences', 'contacts', 'projects'])
            ->where('username', 'sendi')
            ->first();
    }

    public function home()
    {
        return view('pages.home', ['user' => $this->user]);
    }

    public function about()
    {
        return view('pages.about', [
            'user' => $this->user,
            'about' => $this->user->about
        ]);
    }

    public function skills()
    {
        return view('pages.skills', ['skills' => $this->user->skills]);
    }

    public function experience()
    {
        return view('pages.experience', ['experiences' => $this->user->experiences]);
    }

    public function contact()
    {
        $publicContacts = $this->user->contacts->where('is_public', true);
        return view('pages.contact', ['contacts' => $publicContacts]);
    }

    public function projects()
    {
        return view('pages.projects', ['projects' => $this->user->projects]);
    }
}