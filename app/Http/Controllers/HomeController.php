<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\ContactMessage;
use App\Models\CtaSection;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\ProcessStep;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\StudioFeature;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $setting = Setting::firstOrNew();

        return view('index', [
            'setting' => $setting,
            'seo' => SeoSetting::where('page', 'home')->first(),
            'hero' => HeroSection::where('status', true)->latest('id')->first(),
            'about' => AboutSection::where('status', true)->latest('id')->first(),
            'services' => Service::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'features' => StudioFeature::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'processSteps' => ProcessStep::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'categories' => PortfolioCategory::where('status', true)->orderBy('sort_order')->orderBy('name')->get(),
            'projects' => PortfolioProject::with('category')
                ->where('status', true)
                ->orderByDesc('featured')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'testimonials' => Testimonial::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'faqs' => Faq::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'socialLinks' => SocialLink::where('status', true)->orderBy('sort_order')->orderBy('id')->get(),
            'cta' => CtaSection::where('status', true)->latest('id')->first(),
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        ContactMessage::create($data);

        return redirect()->to(route('home').'#contact')->with('success', 'Thank you. Your message has been sent and we will reply soon.');
    }
}
