@extends('admin.layouts.app')

@section('title', 'Website Settings')

@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Website Settings', 'subtitle' => 'Manage branding, contact information, footer, and SEO'])
    @include('admin.components.alerts')

    <div class="card">
        <div class="card-header"><h4 class="card-title mb-0">General Settings</h4></div>
        <div class="card-body">
            @include('admin.setting.form')
        </div>
    </div>
</div>
@endsection
