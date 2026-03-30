<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Benners;
use App\Models\News;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $benners = Benners::all();

        $featureds = News::where('is_featured', true)->get();
        $news = News::orderBy('created_at', 'desc')->get()->take(4);
        $authors = Author::all()->take(5);
        
        return view('pages.landing', compact('benners','featureds', 'news', 'authors'));
    }
}
