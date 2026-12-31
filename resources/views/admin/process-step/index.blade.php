@extends('admin.layouts.app')
@section('title', 'Process Steps')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Process Steps', 'subtitle' => 'Manage Brief, Plan, Make, and Deliver steps'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Process Steps</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.process-steps.create') }}">+ New Step</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Step</th><th>Title</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($processSteps as $processStep)<tr><td>{{ $processSteps->firstItem() + $loop->index }}</td><td>{{ $processStep->step_number }}</td><td><strong>{{ $processStep->title }}</strong><br><small class="text-muted">{{ \Illuminate\Support\Str::limit($processStep->description, 80) }}</small></td><td>{{ $processStep->sort_order }}</td><td><span class="badge badge-{{ $processStep->status ? 'success' : 'secondary' }}">{{ $processStep->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.process-steps.edit', $processStep) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.process-steps.destroy', $processStep) }}" onsubmit="return confirm('Delete this step?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-4">No process steps yet.</td></tr>@endforelse
        </tbody></table>{{ $processSteps->links() }}
    </div></div>
</div>
@endsection
