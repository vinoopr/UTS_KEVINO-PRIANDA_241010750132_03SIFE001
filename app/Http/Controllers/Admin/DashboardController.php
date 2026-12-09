<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Instrument;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'products' => Instrument::count(),
            'articles' => Article::count(),
            'galleries' => Gallery::count(),
            'hasProfile' => CompanyProfile::exists(),
        ]);
    }
}
