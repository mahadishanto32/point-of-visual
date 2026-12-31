@extends('admin.layouts.app')
@section('title', 'Contact Messages')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Contact Messages', 'subtitle' => 'Review and manage client inquiries'])
    @include('admin.components.alerts')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All Messages</h4><form method="GET"><select name="status" class="form-control form-control-sm" onchange="this.form.submit()"><option value="">All statuses</option>@foreach (['unread', 'read', 'replied', 'archived'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></form></div>
        <div class="card-body table-responsive"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>Client</th><th>Contact</th><th>Service</th><th>Message</th><th>Status</th><th>Received</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($messages as $message)<tr class="{{ $message->status === 'unread' ? 'table-warning' : '' }}"><td>{{ $messages->firstItem() + $loop->index }}</td><td><strong>{{ $message->name }}</strong></td><td>{{ $message->email }}<br><small>{{ $message->phone }}</small></td><td>{{ $message->service ?? '—' }}</td><td>{{ \Illuminate\Support\Str::limit($message->message, 70) }}</td><td><span class="badge badge-{{ $message->status === 'unread' ? 'warning' : ($message->status === 'replied' ? 'success' : 'secondary') }}">{{ ucfirst($message->status) }}</span></td><td>{{ $message->created_at?->format('d M Y H:i') }}</td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.contact-messages.show', $message) }}">View</a> <form class="d-inline" method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="8" class="text-center text-muted py-4">No contact messages found.</td></tr>@endforelse
        </tbody></table>{{ $messages->links() }}</div>
    </div>
</div>
@endsection
