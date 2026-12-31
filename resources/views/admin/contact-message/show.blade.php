@extends('admin.layouts.app')
@section('title', 'Contact Message')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Contact Message', 'subtitle' => 'Message from '.$contactMessage->name, 'parent' => ['label' => 'Contact Messages', 'url' => route('admin.contact-messages.index')], 'active' => 'View'])
    @include('admin.components.alerts')
    <div class="row">
        <div class="col-lg-8"><div class="card"><div class="card-header"><h4 class="card-title mb-0">Client Inquiry</h4></div><div class="card-body"><p style="white-space: pre-line">{{ $contactMessage->message }}</p><hr><dl class="row mb-0"><dt class="col-sm-3">Name</dt><dd class="col-sm-9">{{ $contactMessage->name }}</dd><dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $contactMessage->email ?? '—' }}</dd><dt class="col-sm-3">Phone</dt><dd class="col-sm-9">{{ $contactMessage->phone ?? '—' }}</dd><dt class="col-sm-3">Service</dt><dd class="col-sm-9">{{ $contactMessage->service ?? '—' }}</dd><dt class="col-sm-3">Received</dt><dd class="col-sm-9">{{ $contactMessage->created_at?->format('d M Y H:i') }}</dd></dl></div></div></div>
        <div class="col-lg-4"><div class="card"><div class="card-header"><h4 class="card-title mb-0">Message Status</h4></div><div class="card-body"><form method="POST" action="{{ route('admin.contact-messages.update', $contactMessage) }}">@csrf @method('PUT')<select name="status" class="form-control mb-3">@foreach (['unread', 'read', 'replied', 'archived'] as $status)<option value="{{ $status }}" @selected($contactMessage->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="btn btn-primary">Update Status</button></form></div></div></div>
    </div>
</div>
@endsection
