@extends('admin.layouts.app')
@section('title', 'Testimonials')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Testimonials', 'subtitle' => 'Manage client feedback and ratings'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Testimonials</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.testimonials.create') }}">+ New Testimonial</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Photo</th><th>Client</th><th>Feedback</th><th>Rating</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($testimonials as $testimonial)<tr><td>{{ $testimonials->firstItem() + $loop->index }}</td><td>@if ($testimonial->photo)<img src="{{ Storage::url($testimonial->photo) }}" width="55" class="img-thumbnail rounded-circle" alt="{{ $testimonial->name }}">@else—@endif</td><td><strong>{{ $testimonial->name }}</strong><br><small>{{ $testimonial->company }}</small></td><td>{{ \Illuminate\Support\Str::limit($testimonial->feedback, 80) }}</td><td>{{ $testimonial->rating }}/5</td><td><span class="badge badge-{{ $testimonial->status ? 'success' : 'secondary' }}">{{ $testimonial->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.testimonials.edit', $testimonial) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Delete this testimonial?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No testimonials yet.</td></tr>@endforelse
        </tbody></table>{{ $testimonials->links() }}
    </div></div>
</div>
@endsection
