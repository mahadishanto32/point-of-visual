@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', [
        'title' => 'Dashboard',
        'subtitle' => 'Overview of website content, assets, and client inquiries',
    ])

    <div class="row">
        @foreach ([
            ['label' => 'Services', 'value' => $counts['services'], 'icon' => 'ti-layout-media-left-alt', 'url' => route('admin.services.index')],
            ['label' => 'Portfolio Projects', 'value' => $counts['projects'], 'icon' => 'ti-briefcase', 'url' => route('admin.portfolio-projects.index')],
            ['label' => 'Testimonials', 'value' => $counts['testimonials'], 'icon' => 'ti-comments', 'url' => route('admin.testimonials.index')],
            ['label' => 'FAQs', 'value' => $counts['faqs'], 'icon' => 'ti-help-alt', 'url' => route('admin.faqs.index')],
            ['label' => 'Files', 'value' => $counts['files'], 'icon' => 'ti-folder', 'url' => route('admin.file-managers.index')],
            ['label' => 'Unread Messages', 'value' => $counts['unreadMessages'], 'icon' => 'ti-email', 'url' => route('admin.contact-messages.index')],
        ] as $stat)
            <div class="col-xl-2 col-lg-4 col-md-6">
                <a href="{{ $stat['url'] }}" class="text-decoration-none">
                    <div class="card">
                        <div class="stat-widget-two card-body">
                            <div class="stat-content">
                                <div class="stat-text">{{ $stat['label'] }}</div>
                                <div class="stat-digit"><i class="{{ $stat['icon'] }}"></i> {{ $stat['value'] }}</div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Recent Contact Messages</h4>
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-primary btn-sm">View all</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Contact</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMessages as $message)
                                <tr>
                                    <td><strong>{{ $message->name }}</strong></td>
                                    <td>{{ $message->email ?: ($message->phone ?: '—') }}</td>
                                    <td>{{ $message->service ?: '—' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $message->status === 'unread' ? 'warning' : ($message->status === 'replied' ? 'success' : 'secondary') }}">
                                            {{ ucfirst($message->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $message->created_at?->format('d M Y H:i') }}</td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.contact-messages.show', $message) }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No contact messages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Content Status</h4></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Active services</span><strong>{{ $statusCounts['activeServices'] }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Published projects</span><strong>{{ $statusCounts['activeProjects'] }}</strong></div>
                    <div class="d-flex justify-content-between border-bottom py-2"><span>Featured projects</span><strong>{{ $statusCounts['featuredProjects'] }}</strong></div>
                    <div class="d-flex justify-content-between py-2"><span>Replied messages</span><strong>{{ $statusCounts['repliedMessages'] }}</strong></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Recent Projects</h4>
                    <a href="{{ route('admin.portfolio-projects.index') }}" class="btn btn-primary btn-sm">View all</a>
                </div>
                <div class="card-body">
                    @forelse ($recentProjects as $project)
                        <div class="d-flex align-items-center justify-content-between border-bottom py-2">
                            <div>
                                <strong>{{ $project->title }}</strong>
                                <br><small class="text-muted">{{ $project->category?->name ?? 'Uncategorized' }}</small>
                            </div>
                            <a href="{{ route('admin.portfolio-projects.edit', $project) }}" class="btn btn-sm btn-light">Edit</a>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No portfolio projects yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Quick Actions</h4></div>
                <div class="card-body">
                    <a href="{{ route('admin.hero-sections.index') }}" class="btn btn-outline-primary mr-2 mb-2">Edit Hero</a>
                    <a href="{{ route('admin.about-sections.index') }}" class="btn btn-outline-primary mr-2 mb-2">Edit About</a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary mr-2 mb-2">Add Service</a>
                    <a href="{{ route('admin.portfolio-projects.create') }}" class="btn btn-outline-primary mr-2 mb-2">Add Project</a>
                    <a href="{{ route('admin.file-managers.create') }}" class="btn btn-outline-primary mr-2 mb-2">Upload File</a>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-primary mr-2 mb-2">Website Settings</a>
                    <a href="{{ route('admin.seo-settings.index') }}" class="btn btn-outline-primary mb-2">SEO Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
