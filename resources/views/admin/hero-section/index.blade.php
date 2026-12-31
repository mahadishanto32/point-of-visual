@extends('admin.layouts.app')
@section('title', 'Hero Section')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Hero Section', 'subtitle' => 'Manage the homepage hero content'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header"><h4 class="card-title mb-0">Hero Content</h4></div><div class="card-body">@include('admin.hero-section.form')</div></div>
</div>
@endsection
