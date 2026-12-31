@extends('admin.layouts.app')
@section('title', 'Portfolio Categories')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Portfolio Categories', 'subtitle' => 'Manage project categories and filtering'])
    @include('admin.components.alerts')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Categories</h4><a href="{{ route('admin.portfolio-categories.create') }}" class="btn btn-primary btn-sm">+ New Category</a></div>
        <div class="card-body table-responsive">
            <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Projects</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
            @forelse ($categories as $category)
                <tr><td>{{ $categories->firstItem() + $loop->index }}</td><td><strong>{{ $category->name }}</strong></td><td><code>{{ $category->slug }}</code></td><td>{{ $category->projects()->count() }}</td><td>{{ $category->sort_order }}</td><td><span class="badge badge-{{ $category->status ? 'success' : 'secondary' }}">{{ $category->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.portfolio-categories.edit', $category) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.portfolio-categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No portfolio categories yet.</td></tr>
            @endforelse
            </tbody></table>{{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
