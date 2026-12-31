@extends('admin.layouts.app')
@section('title', 'Portfolio Projects')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Portfolio Projects', 'subtitle' => 'Manage projects, galleries, categories, and URLs'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Projects</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.portfolio-projects.create') }}">+ New Project</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Thumbnail</th><th>Title</th><th>Category</th><th>Featured</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($projects as $project)<tr><td>{{ $projects->firstItem() + $loop->index }}</td><td>@if ($project->thumbnail)<img src="{{ Storage::url($project->thumbnail) }}" width="70" class="img-thumbnail" alt="{{ $project->title }}">@else<span class="text-muted">—</span>@endif</td><td><strong>{{ $project->title }}</strong><br><code>{{ $project->slug }}</code></td><td>{{ $project->category?->name ?? '—' }}</td><td><span class="badge badge-{{ $project->featured ? 'primary' : 'light' }}">{{ $project->featured ? 'Yes' : 'No' }}</span></td><td><span class="badge badge-{{ $project->status ? 'success' : 'secondary' }}">{{ $project->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.portfolio-projects.edit', $project) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.portfolio-projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No portfolio projects yet.</td></tr>@endforelse
        </tbody></table>{{ $projects->links() }}
    </div></div>
</div>
@endsection
