@extends('admin.layouts.app')
@section('title', 'File Manager')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'File Manager', 'subtitle' => 'Manage images, videos, documents, and assets'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Files</h4><div><form method="GET" class="d-inline mr-2"><select name="type" class="form-control form-control-sm d-inline-block" onchange="this.form.submit()"><option value="">All types</option>@foreach (['image', 'video', 'document'] as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>@endforeach</select></form><a class="btn btn-primary btn-sm" href="{{ route('admin.file-managers.create') }}">+ Upload File</a></div></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Preview</th><th>Name</th><th>Type</th><th>Size</th><th>Uploaded</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($files as $file)<tr><td>{{ $files->firstItem() + $loop->index }}</td><td>@if ($file->file_type === 'image')<img src="{{ Storage::url($file->file_path) }}" width="70" class="img-thumbnail" alt="{{ $file->alt_text }}">@else<i class="ti-file icon-xl"></i>@endif</td><td><strong>{{ $file->name }}</strong><br><small class="text-muted">{{ $file->file_name }}</small></td><td>{{ ucfirst($file->file_type) }}</td><td>{{ number_format($file->file_size / 1024, 1) }} KB</td><td>{{ $file->created_at?->format('d M Y') }}</td><td class="text-right"><a class="btn btn-sm btn-light" href="{{ Storage::url($file->file_path) }}" target="_blank">Open</a> <a class="btn btn-sm btn-info" href="{{ route('admin.file-managers.edit', $file) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.file-managers.destroy', $file) }}" onsubmit="return confirm('Delete this file?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No files uploaded yet.</td></tr>@endforelse
        </tbody></table>{{ $files->links() }}
    </div></div>
</div>
@endsection
