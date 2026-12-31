@extends('admin.layouts.app')
@section('title', 'SEO Settings')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'SEO Settings', 'subtitle' => 'Manage page metadata and social sharing image'])
    @include('admin.components.alerts')
    <div class="card"><div class="card-header"><h4 class="card-title mb-0">Page Metadata</h4></div><div class="card-body">
        <form method="POST" action="{{ route('admin.seo-settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-admin.form.input name="page" label="Page" :value="$seoSetting->page ?? 'home'" :required="true" help="A unique page key such as home, about, or portfolio." />
            <x-admin.form.input name="meta_title" label="Meta Title" :value="$seoSetting->meta_title" />
            <x-admin.form.textarea name="meta_description" label="Meta Description" :value="$seoSetting->meta_description" :rows="3" />
            <x-admin.form.textarea name="meta_keywords" label="Meta Keywords" :value="$seoSetting->meta_keywords" :rows="2" />
            <x-admin.form.image name="og_image" label="OG Image" :value="$seoSetting->og_image" />
            @include('admin.components.form-actions', ['submit' => 'Save SEO Settings', 'cancelUrl' => route('dashboard')])
        </form>
    </div></div>
</div>
@endsection
