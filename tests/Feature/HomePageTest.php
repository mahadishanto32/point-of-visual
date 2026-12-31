<?php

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
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('renders the homepage from database content', function () {
    Setting::create([
        'site_name' => 'Dynamic Studio',
        'tagline' => 'Database driven website',
        'meta_title' => 'Dynamic Studio Home',
    ]);
    SeoSetting::create(['page' => 'home', 'meta_description' => 'Dynamic description']);
    HeroSection::create(['title' => 'Dynamic hero', 'status' => true]);
    AboutSection::create(['title' => 'Dynamic about', 'highlights' => ['Fast delivery'], 'status' => true]);
    $service = Service::create(['title' => 'Dynamic service', 'slug' => 'dynamic-service', 'features' => ['Research'], 'status' => true]);
    StudioFeature::create(['title' => 'Dynamic feature', 'points' => ['Reliable'], 'status' => true]);
    ProcessStep::create(['step_number' => '01', 'title' => 'Dynamic process', 'status' => true]);
    $category = PortfolioCategory::create(['name' => 'Dynamic category', 'slug' => 'dynamic-category']);
    PortfolioProject::create(['title' => 'Dynamic project', 'slug' => 'dynamic-project', 'portfolio_category_id' => $category->id, 'status' => true]);
    Testimonial::create(['name' => 'Dynamic client', 'feedback' => 'Excellent work', 'rating' => 5, 'status' => true]);
    Faq::create(['question' => 'Dynamic question?', 'answer' => 'Dynamic answer.', 'status' => true]);
    SocialLink::create(['platform' => 'Facebook', 'url' => 'https://facebook.com', 'status' => true]);
    CtaSection::create(['title' => 'Dynamic CTA', 'status' => true]);

    get(route('home'))
        ->assertOk()
        ->assertSee('Dynamic Studio')
        ->assertSee('Dynamic hero')
        ->assertSee('Dynamic about')
        ->assertSee('Dynamic service')
        ->assertSee('Dynamic feature')
        ->assertSee('Dynamic process')
        ->assertSee('Dynamic project')
        ->assertSee('Dynamic client')
        ->assertSee('Dynamic question?')
        ->assertSee('Dynamic CTA');
});

it('stores homepage contact submissions', function () {
    post(route('contact.store'), [
        'name' => 'Website visitor',
        'email' => 'visitor@example.com',
        'phone' => '01700000000',
        'service' => 'Dynamic service',
        'message' => 'I need a website.',
    ])->assertRedirect(route('home').'#contact');

    expect(ContactMessage::query()->where('email', 'visitor@example.com')->exists())->toBeTrue();
});

it('renders the admin dashboard from database content', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    Service::create(['title' => 'Dashboard service', 'slug' => 'dashboard-service']);
    ContactMessage::create(['name' => 'Dashboard client', 'message' => 'Dashboard message']);

    actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard client')
        ->assertSee('Unread Messages')
        ->assertSee('Content Status');
});
