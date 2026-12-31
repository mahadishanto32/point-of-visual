@extends('admin.layouts.app')
@section('title', 'Create Testimonial')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create Testimonial', 'subtitle' => 'Add client feedback', 'parent' => ['label' => 'Testimonials', 'url' => route('admin.testimonials.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.testimonial.form')</div></div></div>
@endsection
