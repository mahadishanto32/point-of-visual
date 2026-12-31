@extends('admin.layouts.app')
@section('title', 'CTA Section')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'CTA Section', 'subtitle' => 'Manage the final call-to-action content'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header"><h4 class="card-title mb-0">CTA Content</h4></div><div class="card-body">@include('admin.cta-section.form')</div></div>
</div>
@endsection
