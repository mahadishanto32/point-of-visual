@extends('admin.layouts.app')

@section('title', 'Services')

@section('content')
<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Services</h4>
                <span>Manage all services</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Services</li>
            </ol>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">All Services</h4>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
                        + New Service
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width:60px">#</th>
                                    <th style="width:60px">Icon</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th style="width:80px">Order</th>
                                    <th style="width:100px">Status</th>
                                    <th style="width:160px" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($services as $service)
                                    <tr>
                                        <td>{{ $services->firstItem() + $loop->index }}</td>
                                        <td>
                                            @if ($service->icon)
                                                <i class="{{ $service->icon }}"></i>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $service->title }}</strong>
                                            @if ($service->short_description)
                                                <br>
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($service->short_description, 60) }}</small>
                                            @endif
                                        </td>
                                        <td><code>{{ $service->slug }}</code></td>
                                        <td>{{ $service->sort_order }}</td>
                                        <td>
                                            @if ($service->status)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.services.edit', $service) }}"
                                               class="btn btn-sm btn-info">Edit</a>
                                            <form action="{{ route('admin.services.destroy', $service) }}"
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete this service?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No services yet.
                                            <a href="{{ route('admin.services.create') }}">Create the first one</a>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $services->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection