@extends('admin.layouts.app')
@section('title', 'About Section')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'About Section', 'subtitle' => 'Manage studio content, image, highlights, and location'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header"><h4 class="card-title mb-0">About Content</h4></div><div class="card-body">@include('admin.about-section.form')</div></div>
</div>
@endsection
