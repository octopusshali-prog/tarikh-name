<?php

namespace App\Http\Controllers\app;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\Article;
use App\Models\FooterSetting;
use App\Models\HeaderSetting;
use App\Models\Intro;
use App\Models\Slider;
use Illuminate\View\View;
use App\Models\Note; 

class MainController extends Controller
{
    public function home(): View
    {
        $sliders = Slider::active()->get();
        $intro = Intro::active()->first();
        $about = AboutSection::active()->first();
        $notes = Note::published()->take(10)->get(); 
        $articles = Article::published()->take(10)->get(); 

        return view('app.index', compact(
            'sliders', 'intro', 'about', 'articles', 'notes'
        ));
    }
}