<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function profile()
    {
        return view('company-profile', ['profile' => CompanyProfile::first()]);
    }

    public function __invoke()
    {
        return view('home', [
            'profile' => CompanyProfile::first(),
            'articles' => Article::latest('id')->get(),
            'galleries' => Gallery::latest('id')->get(),
        ]);
    }
}
