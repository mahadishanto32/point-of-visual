@extends('admin.layouts.app')
@section('title', 'Social Links')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Social Links', 'subtitle' => 'Manage social media profiles'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Social Links</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.social-links.create') }}">+ New Social Link</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Platform</th><th>Icon</th><th>URL</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($socialLinks as $socialLink)<tr><td>{{ $socialLinks->firstItem() + $loop->index }}</td><td><strong>{{ $socialLink->platform }}</strong></td><td>@if ($socialLink->icon)<i class="{{ $socialLink->icon }}"></i>@else—@endif</td><td><a href="{{ $socialLink->url }}" target="_blank" rel="noopener">{{ $socialLink->url }}</a></td><td>{{ $socialLink->sort_order }}</td><td><span class="badge badge-{{ $socialLink->status ? 'success' : 'secondary' }}">{{ $socialLink->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.social-links.edit', $socialLink) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.social-links.destroy', $socialLink) }}" onsubmit="return confirm('Delete this social link?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No social links yet.</td></tr>@endforelse
        </tbody></table>{{ $socialLinks->links() }}
    </div></div>
</div>
@endsection
