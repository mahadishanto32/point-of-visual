@extends('admin.layouts.app')
@section('title', 'Studio Features')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Studio Features', 'subtitle' => 'Manage why clients choose the studio'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Studio Features</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.studio-features.create') }}">+ New Feature</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Icon</th><th>Title</th><th>Points</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($studioFeatures as $feature)<tr><td>{{ $studioFeatures->firstItem() + $loop->index }}</td><td>@if ($feature->icon)<i class="{{ $feature->icon }}"></i>@else—@endif</td><td><strong>{{ $feature->title }}</strong><br><small class="text-muted">{{ \Illuminate\Support\Str::limit($feature->description, 70) }}</small></td><td>{{ count($feature->points ?? []) }}</td><td>{{ $feature->sort_order }}</td><td><span class="badge badge-{{ $feature->status ? 'success' : 'secondary' }}">{{ $feature->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.studio-features.edit', $feature) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.studio-features.destroy', $feature) }}" onsubmit="return confirm('Delete this feature?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No studio features yet.</td></tr>@endforelse
        </tbody></table>{{ $studioFeatures->links() }}
    </div></div>
</div>
@endsection
