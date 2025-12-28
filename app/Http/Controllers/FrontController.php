<?php

namespace App\Http\Controllers;

use App\Models\OurTeam;
use App\Models\Product;
use App\Models\HeroSection;
use App\Models\Testimonial;
use App\Models\CompanyAbout;
use App\Models\OurPrinciple;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CompanyStatistic;
use App\Http\Requests\StoreAppointmentRequest;

class FrontController extends Controller
{
    //
    public function index()
    {
        $hero_sections = HeroSection::take(1)->get();

        $statistics = CompanyStatistic::take(4)->get();

        $principles = OurPrinciple::take(4)->get();
        
        $products = Product::take (3)->get();

        $teams = OurTeam::take (7)->get();

        $testimonials = Testimonial::take(10)->get();

        return view('front.index', compact('statistics', 'principles', 'products', 'teams', 'testimonials', 'hero_sections'));
    }

    public function team()
    {
        $teams = OurTeam::take(7)->get();
        $statistics = CompanyStatistic::take(4)->get();
        
        return view('front.team', compact('teams', 'statistics'));
    }

    public function product()
    {
        
    }

    public function company()
    {
        
    }

    public function blog()
    {
        
    }

    public function about()
    {

        $abouts = CompanyAbout::take(2)->get();
        $statistics = CompanyStatistic::take(4)->get();

        return view('front.about', compact('abouts', 'statistics'));
    }

    public function appointment()
    {
        $testimonials = Testimonial::take(4)->get();
        $products = Product::take(3)->get();
        return view('front.appointment', compact('testimonials', 'products'));
    }

    public function appointment_store(StoreAppointmentRequest $request)
    {
        DB::transaction(function () use ($request) {
            $validated = $request->validated();
            $newAppointment = Appointment::create($validated);
        });

        return redirect()->route('front.index');
        
    }
}