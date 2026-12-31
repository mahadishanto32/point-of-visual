<?php

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\FileManager;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\StudioFeature;
use App\Models\Testimonial;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('renders every admin page for an administrator', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $category = PortfolioCategory::create(['name' => 'Brand', 'slug' => 'brand']);
    $service = Service::create(['title' => 'Design', 'slug' => 'design']);
    $project = PortfolioProject::create(['title' => 'Project', 'slug' => 'project', 'portfolio_category_id' => $category->id]);
    $file = FileManager::create(['name' => 'Asset', 'file_name' => 'asset.jpg', 'file_path' => 'uploads/asset.jpg']);
    $message = ContactMessage::create(['name' => 'Client', 'message' => 'Hello']);

    $pages = [
        route('admin.settings.index'),
        route('admin.seo-settings.index'),
        route('admin.hero-sections.index'),
        route('admin.about-sections.index'),
        route('admin.cta-sections.index'),
        route('admin.services.index'),
        route('admin.services.create'),
        route('admin.services.edit', $service),
        route('admin.file-managers.index'),
        route('admin.file-managers.create'),
        route('admin.file-managers.edit', $file),
        route('admin.portfolio-categories.index'),
        route('admin.portfolio-categories.create'),
        route('admin.portfolio-categories.edit', $category),
        route('admin.portfolio-projects.index'),
        route('admin.portfolio-projects.create'),
        route('admin.portfolio-projects.edit', $project),
        route('admin.process-steps.index'),
        route('admin.process-steps.create'),
        route('admin.process-steps.edit', ProcessStep::create(['title' => 'Brief'])),
        route('admin.studio-features.index'),
        route('admin.studio-features.create'),
        route('admin.studio-features.edit', StudioFeature::create(['title' => 'Quality'])),
        route('admin.faqs.index'),
        route('admin.faqs.create'),
        route('admin.faqs.edit', Faq::create(['question' => 'Question?', 'answer' => 'Answer.'])),
        route('admin.social-links.index'),
        route('admin.social-links.create'),
        route('admin.social-links.edit', SocialLink::create(['platform' => 'Facebook', 'url' => 'https://facebook.com'])),
        route('admin.testimonials.index'),
        route('admin.testimonials.create'),
        route('admin.testimonials.edit', Testimonial::create(['name' => 'Client', 'feedback' => 'Great work', 'rating' => 5])),
        route('admin.contact-messages.index'),
        route('admin.contact-messages.show', $message),
    ];

    actingAs($admin);

    foreach ($pages as $page) {
        get($page)->assertOk();
    }
});

it('denies admin pages to non-admin users', function () {
    $user = User::factory()->create(['is_admin' => false]);

    actingAs($user)->get(route('admin.settings.index'))->assertForbidden();
});
