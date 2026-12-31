@extends('admin.layouts.app')
@section('title', 'Edit Testimonial')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit Testimonial', 'subtitle' => 'Update feedback from '.$testimonial->name, 'parent' => ['label' => 'Testimonials', 'url' => route('admin.testimonials.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.testimonial.form', ['testimonial' => $testimonial])</div></div></div>
@endsection
