@extends('admin.layouts.app')
@section('title', 'FAQs')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'FAQs', 'subtitle' => 'Manage frequently asked questions'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h4 class="card-title mb-0">All FAQs</h4><a class="btn btn-primary btn-sm" href="{{ route('admin.faqs.create') }}">+ New FAQ</a></div><div class="card-body table-responsive">
        <table class="table table-hover mb-0"><thead><tr><th>#</th><th>Question</th><th>Answer</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
        @forelse ($faqs as $faq)<tr><td>{{ $faqs->firstItem() + $loop->index }}</td><td><strong>{{ $faq->question }}</strong></td><td>{{ \Illuminate\Support\Str::limit($faq->answer, 90) }}</td><td>{{ $faq->sort_order }}</td><td><span class="badge badge-{{ $faq->status ? 'success' : 'secondary' }}">{{ $faq->status ? 'Active' : 'Inactive' }}</span></td><td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.faqs.edit', $faq) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?');">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-4">No FAQs yet.</td></tr>@endforelse
        </tbody></table>{{ $faqs->links() }}
    </div></div>
</div>
@endsection
