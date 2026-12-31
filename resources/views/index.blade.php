<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $seo?->meta_title ?: ($setting->meta_title ?: ($setting->site_name ?: 'Point of Visual')) }}</title>
    <meta name="description" content="{{ $seo?->meta_description ?: ($setting->meta_description ?: ($setting->tagline ?? '')) }}">
    @if ($seo?->meta_keywords)
        <meta name="keywords" content="{{ $seo->meta_keywords }}">
    @endif
    @if ($seo?->og_image || $setting->og_image)
        <meta property="og:image" content="{{ Storage::url($seo?->og_image ?: $setting->og_image) }}">
    @endif

    <link href="{{ $setting->favicon ? Storage::url($setting->favicon) : asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700;800;900&family=Libre+Franklin:wght@300;400;500;600;700;800&family=PT+Mono:wght@400&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center">
        <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
            @if ($setting->logo)
                <img src="{{ Storage::url($setting->logo) }}" alt="{{ $setting->site_name }}">
            @else
                <img src="{{ asset('assets/img/logo.png') }}" alt="{{ $setting->site_name ?: 'Point of Visual' }} Logo">
            @endif
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="#hero" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#portfolio">Work</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#faq">FAQ</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="#contact">Start a project</a>
    </div>
</header>

<main class="main">
    @if ($hero)
        <section id="hero" class="hero section cobalt">
            <div class="container">
                <div class="row gy-5 align-items-center">
                    <div class="col-lg-5">
                        <h1>{{ $hero->title }}</h1>
                        @if ($hero->subtitle)<p class="lead-copy">{{ $hero->subtitle }}</p>@endif
                        @if ($hero->description)<p>{{ $hero->description }}</p>@endif
                        <div class="hero-actions">
                            @if ($hero->primary_button_text)
                                <a href="{{ $hero->primary_button_url ?: '#contact' }}" class="btn-pov">{{ $hero->primary_button_text }}</a>
                            @endif
                            @if ($hero->secondary_button_text)
                                <a href="{{ $hero->secondary_button_url ?: '#portfolio' }}" class="btn-pov-ghost">{{ $hero->secondary_button_text }}</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-7">
                        @if ($hero->hero_image)
                            <div class="showcase">
                                <a href="#portfolio" class="show-card c-web">
                                    <img src="{{ Storage::url($hero->hero_image) }}" alt="{{ $hero->title }}">
                                    <span>{{ $setting->site_name ?: 'Featured work' }}</span>
                                </a>
                            </div>
                        @elseif ($projects->isNotEmpty())
                            <div class="showcase">
                                @foreach ($projects->take(4) as $project)
                                    <a href="#portfolio" class="show-card {{ ['c-web', 'c-dash', 'c-design', 'c-video'][$loop->index] }}">
                                        @if ($project->thumbnail)<img src="{{ Storage::url($project->thumbnail) }}" alt="{{ $project->title }}">@endif
                                        <span>{{ $project->title }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <div class="hero-facts">
                    <p><strong>{{ $services->count() }}</strong> services under one roof</p>
                    <p><strong>{{ $processSteps->count() }}</strong> steps from brief to delivery</p>
                    <p><strong>{{ $projects->count() }}</strong> published projects</p>
                    <p><strong>{{ $testimonials->count() }}</strong> client testimonials</p>
                </div>
            </div>
        </section>
    @endif

    @if ($about)
        <section id="about" class="about section light-background">
            <div class="container section-title" data-aos="fade-up">
                <h2>{{ $about->title }}</h2>
                @if ($about->description)<p>{{ $about->description }}</p>@endif
            </div>
            <div class="container">
                <div class="row gy-5 align-items-center">
                    <div class="col-lg-5" data-aos="fade-up">
                        <div class="about-media">
                            <img src="{{ $about->image ? Storage::url($about->image) : asset('assets/img/about/about-portrait-3.webp') }}" class="img-fluid" alt="{{ $about->title }}">
                            @if ($about->location)
                                <div class="since paper"><span>Based in</span><strong>{{ $about->location }}</strong></div>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                        <div class="about-text">
                            @if ($about->content)<div class="statement">{!! nl2br(e($about->content)) !!}</div>@endif
                            @if (! empty($about->highlights))
                                <ul class="checks">
                                    @foreach ($about->highlights as $highlight)
                                        <li><i class="bi bi-check2"></i>{{ $highlight }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="about-foot">
                                <a href="#services" class="btn-pov">Explore services</a>
                                <p><strong>{{ $setting->site_name ?: 'Point of Visual' }}</strong>{{ $setting->tagline }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($services->isNotEmpty())
        <section id="services" class="services section">
            <div class="container section-title" data-aos="fade-up">
                <h2>{{ $services->count() }} services, one team</h2>
                <p>Take one service on its own, or combine them into a single project. Pick a service to pre-fill the enquiry form below.</p>
            </div>
            <div class="container">
                <div class="service-list">
                    @foreach ($services as $service)
                        <a href="#contact" class="service {{ $loop->last ? 'service-wide' : '' }}" data-service="{{ $service->title }}" data-aos="fade-up">
                            <span class="num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <i class="{{ $service->icon ?: 'bi bi-briefcase' }}"></i>
                            <div>
                                <h3>{{ $service->title }}</h3>
                                <p>{{ $service->short_description ?: $service->description }}</p>
                                @if (! empty($service->features))
                                    <ul class="service-tags">
                                        @foreach ($service->features as $feature)<li>{{ $feature }}</li>@endforeach
                                    </ul>
                                @endif
                            </div>
                            <span class="go">Get service</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($features->isNotEmpty())
        <section id="features" class="features section dark-background">
            <div class="container section-title" data-aos="fade-up">
                <h2>Why clients keep us on</h2>
                <p>What we do on every project, whatever the service.</p>
            </div>
            <div class="container" data-aos="fade-up">
                <ul class="nav switcher" role="tablist">
                    @foreach ($features as $feature)
                        <li role="presentation"><button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button" role="tab" data-bs-toggle="pill" data-bs-target="#feature-{{ $feature->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $feature->title }}</button></li>
                    @endforeach
                </ul>
                <div class="tab-content">
                    @foreach ($features as $feature)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="feature-{{ $feature->id }}" role="tabpanel">
                            <div class="panel">
                                <div class="panel-text">
                                    <h3>{{ $feature->title }}</h3>
                                    @if ($feature->description)<p>{{ $feature->description }}</p>@endif
                                    @if (! empty($feature->points))
                                        <ul>@foreach ($feature->points as $point)<li><i class="bi bi-check2"></i>{{ $point }}</li>@endforeach</ul>
                                    @endif
                                </div>
                                @if ($feature->image)
                                    <div class="panel-visual"><img src="{{ Storage::url($feature->image) }}" class="img-fluid" alt="{{ $feature->title }}"></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($processSteps->isNotEmpty())
        <section id="process" class="process section">
            <div class="container section-title" data-aos="fade-up">
                <h2>{{ $processSteps->count() }} steps, no surprises</h2>
                <p>The same rhythm for a website, a software build, a video or a design pack.</p>
            </div>
            <div class="container">
                <ol class="steps">
                    @foreach ($processSteps as $step)
                        <li class="{{ $loop->last ? 'now' : '' }}" data-aos="fade-up">
                            <span class="when {{ $loop->last ? 'marker' : '' }}">{{ $step->step_number ?: 'Step '.$loop->iteration }}</span>
                            <span class="big">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $step->title }}</h3>
                            @if ($step->description)<p>{{ $step->description }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($projects->isNotEmpty())
        <section id="portfolio" class="portfolio section light-background">
            <div class="container section-title" data-aos="fade-up">
                <h2>The kind of work we produce</h2>
                <p>A look at the formats we work in. Tell us what you are planning and we will share examples closest to your brief.</p>
            </div>
            <div class="container">
                <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
                    <ul class="portfolio-filters isotope-filters" data-aos="fade-up">
                        <li data-filter="*" class="filter-active">All</li>
                        @foreach ($categories as $category)
                            <li data-filter=".filter-category-{{ $category->id }}">{{ $category->name }}</li>
                        @endforeach
                    </ul>
                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="100">
                        @foreach ($projects as $project)
                            @php($preview = $project->thumbnail ?: ($project->gallery[0] ?? null))
                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item {{ $project->portfolio_category_id ? 'filter-category-'.$project->portfolio_category_id : '' }}">
                                <a href="{{ $preview ? Storage::url($preview) : ($project->project_url ?: '#') }}" class="glightbox work" data-gallery="portfolio-gallery" data-description="{{ $project->description }}" title="{{ $project->title }}">
                                    @if ($preview)<img src="{{ Storage::url($preview) }}" class="img-fluid" alt="{{ $project->title }}">@endif
                                    <span class="work-meta"><strong>{{ $project->title }}</strong><em>{{ $project->service_name ?: ($project->category?->name ?? 'Project') }}</em></span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section id="testimonials" class="testimonials section">
            <div class="container section-title" data-aos="fade-up">
                <h2>What clients say</h2>
                <p>Feedback from the businesses we have worked with.</p>
            </div>
            <div class="container">
                <div class="row gy-4">
                    @foreach ($testimonials as $testimonial)
                        <div class="col-lg-4" data-aos="fade-up">
                            <div class="card h-100"><div class="card-body">
                                <p>{{ $testimonial->feedback }}</p>
                                <p class="mb-1"><strong>{{ $testimonial->name }}</strong></p>
                                @if ($testimonial->company)<small class="text-muted">{{ $testimonial->company }}</small>@endif
                                <p class="mt-2 mb-0" aria-label="{{ $testimonial->rating }} out of 5 stars">{{ str_repeat('★', $testimonial->rating) }}</p>
                            </div></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section id="faq" class="faq section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Questions we hear first</h2>
                <p>Straight answers about cost, timing and how we work together.</p>
            </div>
            <div class="container">
                <div class="row gx-lg-5">
                    @foreach ($faqs->chunk((int) ceil($faqs->count() / 2)) as $column)
                        <div class="col-lg-6" data-aos="fade-up">
                            @foreach ($column as $faq)
                                <div class="faq-item {{ $loop->first && $loop->parent->first ? 'faq-active' : '' }}">
                                    <h3>{{ $faq->question }}</h3>
                                    <div class="faq-content"><p>{!! nl2br(e($faq->answer)) !!}</p></div>
                                    <i class="faq-toggle bi bi-plus-lg"></i>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="contact" class="contact section light-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Tell us what you are working on</h2>
            <p>Send a few lines about the project and we will reply with next steps and a time to talk.</p>
        </div>
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="desk">
                        <div class="desk-person">
                            <span class="desk-mark" aria-hidden="true"><i class="bi bi-chat-dots"></i></span>
                            <p><strong>{{ $setting->site_name ?: 'Point of Visual' }}</strong>You will hear back from the person who will work on your project.</p>
                        </div>
                        <dl>
                            @if ($setting->phone)<div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $setting->phone) }}">{{ $setting->phone }}</a></dd></div>@endif
                            @if ($setting->whatsapp)<div><dt>WhatsApp</dt><dd><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener">Chat on WhatsApp</a></dd></div>@endif
                            @if ($setting->email)<div><dt>Email</dt><dd><a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></dd></div>@endif
                            @if ($setting->working_hours)<div><dt>Hours</dt><dd>{{ $setting->working_hours }}</dd></div>@endif
                            @if ($setting->address)<div><dt>Studio</dt><dd>{{ $setting->address }}</dd></div>@endif
                        </dl>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if ($errors->any())
                        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif
                    <form action="{{ route('contact.store') }}" method="post" class="php-email-form">
                        @csrf
                        <div class="row gy-4">
                            <div class="col-md-6"><label for="contact-name">Your name</label><input type="text" name="name" id="contact-name" class="form-control" value="{{ old('name') }}" autocomplete="name" required></div>
                            <div class="col-md-6"><label for="contact-email">Email</label><input type="email" name="email" id="contact-email" class="form-control" value="{{ old('email') }}" autocomplete="email"></div>
                            <div class="col-md-6"><label for="contact-phone">Phone or WhatsApp</label><input type="text" name="phone" id="contact-phone" class="form-control" value="{{ old('phone') }}" autocomplete="tel"></div>
                            <div class="col-md-6">
                                <label for="contact-service">Service</label>
                                <select name="service" id="contact-service" class="form-control">
                                    <option value="Not sure yet">Not sure yet</option>
                                    @foreach ($services as $service)<option value="{{ $service->title }}" @selected(old('service') === $service->title)>{{ $service->title }}</option>@endforeach
                                    <option value="Several services">Several services</option>
                                </select>
                            </div>
                            <div class="col-12"><label for="contact-message">What would you like to get done?</label><textarea name="message" id="contact-message" rows="5" class="form-control" required>{{ old('message') }}</textarea></div>
                            <div class="col-12"><div class="send-row"><button type="submit" class="btn-pov">Send message</button><p>We reply within one business day.</p></div></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @if ($cta)
        <section id="call-to-action" class="call-to-action section">
            <div class="panel marker" data-aos="fade-up" @if ($cta->background_image) style="background-image: url('{{ Storage::url($cta->background_image) }}')" @endif>
                <div class="container"><div class="panel-grid"><div class="panel-text">
                    <h2>{{ $cta->title }}</h2>
                    @if ($cta->description)<p>{{ $cta->description }}</p>@endif
                    <div class="panel-actions">
                        @if ($cta->primary_button_text)<a href="{{ $cta->primary_button_url ?: '#contact' }}" class="btn-pov">{{ $cta->primary_button_text }}</a>@endif
                        @if ($cta->secondary_button_text)<a href="{{ $cta->secondary_button_url ?: '#contact' }}" class="btn-pov-ghost">{{ $cta->secondary_button_text }}</a>@endif
                    </div>
                </div></div></div>
            </div>
        </section>
    @endif
</main>

<footer id="footer" class="footer dark-background">
    <div class="footer-top"><div class="container"><div class="row gy-4">
        <div class="col-lg-4 footer-about">
            <a href="{{ route('home') }}" class="logo d-flex align-items-center"><span class="sitename">{{ $setting->site_name ?: 'Point of Visual' }}</span></a>
            <p class="blurb">{{ $setting->tagline }}</p>
            <div class="footer-contact pt-2">
                @if ($setting->address)<p>{{ $setting->address }}</p>@endif
                @if ($setting->phone)<p><strong>Phone:</strong> <span>{{ $setting->phone }}</span></p>@endif
                @if ($setting->email)<p><strong>Email:</strong> <span>{{ $setting->email }}</span></p>@endif
                @if ($setting->working_hours)<p><strong>Hours:</strong> <span>{{ $setting->working_hours }}</span></p>@endif
            </div>
        </div>
        <div class="col-lg-2 col-6 footer-links"><h4>Company</h4><ul><li><a href="#about">About</a></li><li><a href="#process">How we work</a></li><li><a href="#faq">Questions</a></li><li><a href="#contact">Contact</a></li></ul></div>
        <div class="col-lg-3 col-6 footer-links"><h4>Services</h4><ul>@foreach ($services as $service)<li><a href="#services">{{ $service->title }}</a></li>@endforeach</ul></div>
        <div class="col-lg-3 col-6 footer-links"><h4>Start</h4><ul><li><a href="#portfolio">Portfolio</a></li>@if ($setting->whatsapp)<li><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $setting->whatsapp) }}" target="_blank" rel="noopener">WhatsApp</a></li>@endif @if ($setting->email)<li><a href="mailto:{{ $setting->email }}">Email us</a></li>@endif</ul></div>
    </div></div></div>
    <div class="copyright text-center"><div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
        <div><span id="year">{{ now()->year }}</span> <strong>{{ $setting->copyright_text ?: ($setting->site_name ?: 'Point of Visual') }}</strong></div>
        <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
            @foreach ($socialLinks as $socialLink)
                <a href="{{ $socialLink->url }}" target="_blank" rel="noopener" aria-label="{{ $socialLink->platform }}"><i class="{{ $socialLink->icon ?: 'bi bi-link-45deg' }}"></i></a>
            @endforeach
        </div>
    </div></div>
</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
<div id="preloader"><div></div><div></div><div></div><div></div></div>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
