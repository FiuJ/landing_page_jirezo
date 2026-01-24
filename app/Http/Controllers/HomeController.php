<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Team;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil Pengaturan Website (Singleton)
        $settings = SiteSetting::first();

        // 2. Ambil Menu dikelompokkan per Kategori
        $categories = Category::with(['services' => function ($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }])
        ->where('is_active', true)
        ->get();

        // 3. Ambil Data Lainnya
        $portfolios = Portfolio::where('is_active', true)->orderBy('sort_order')->get();
        $teams = Team::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::orderBy('sort_order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact(
            'settings',
            'categories',
            'portfolios',
            'teams',
            'testimonials',
            'faqs'
        ));
    }
}