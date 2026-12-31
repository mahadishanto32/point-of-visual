<!-- Sidebar start -->
<div class="quixnav">
    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a href="{{ route('dashboard') }}" aria-expanded="false">
                    <i class="icon icon-single-04"></i><span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-label">Website Content</li>
            <li><a href="{{ route('admin.hero-sections.index') }}"><i class="icon icon-image"></i><span class="nav-text">Hero Section</span></a></li>
            <li><a href="{{ route('admin.about-sections.index') }}"><i class="icon icon-single-copy-06"></i><span class="nav-text">About Section</span></a></li>
            <li><a href="{{ route('admin.services.index') }}"><i class="icon icon-layout-25"></i><span class="nav-text">Services</span></a></li>
            <li><a href="{{ route('admin.process-steps.index') }}"><i class="icon icon-chart-bar-33"></i><span class="nav-text">Process Steps</span></a></li>
            <li><a href="{{ route('admin.studio-features.index') }}"><i class="icon icon-star"></i><span class="nav-text">Studio Features</span></a></li>
            <li><a href="{{ route('admin.faqs.index') }}"><i class="icon icon-question"></i><span class="nav-text">FAQs</span></a></li>
            <li><a href="{{ route('admin.cta-sections.index') }}"><i class="icon icon-bell"></i><span class="nav-text">CTA Section</span></a></li>

            <li class="nav-label">Portfolio</li>
            <li><a href="{{ route('admin.portfolio-categories.index') }}"><i class="icon icon-tag"></i><span class="nav-text">Categories</span></a></li>
            <li><a href="{{ route('admin.portfolio-projects.index') }}"><i class="icon icon-briefcase"></i><span class="nav-text">Projects</span></a></li>

            <li class="nav-label">Communication</li>
            <li><a href="{{ route('admin.contact-messages.index') }}"><i class="icon icon-envelope-open"></i><span class="nav-text">Contact Messages</span></a></li>
            <li><a href="{{ route('admin.social-links.index') }}"><i class="icon icon-share"></i><span class="nav-text">Social Links</span></a></li>
            <li><a href="{{ route('admin.testimonials.index') }}"><i class="icon icon-speech"></i><span class="nav-text">Testimonials</span></a></li>

            <li class="nav-label">Assets and Configuration</li>
            <li><a href="{{ route('admin.file-managers.index') }}"><i class="icon icon-folder"></i><span class="nav-text">File Manager</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="icon icon-settings"></i><span class="nav-text">Website Settings</span></a></li>
            <li><a href="{{ route('admin.seo-settings.index') }}"><i class="icon icon-globe-2"></i><span class="nav-text">SEO Settings</span></a></li>
        </ul>
    </div>
</div>
<!-- Sidebar end -->
