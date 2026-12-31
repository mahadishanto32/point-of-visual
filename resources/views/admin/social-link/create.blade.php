@extends('admin.layouts.app')
@section('title', 'Create Social Link')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create Social Link', 'subtitle' => 'Add a social profile', 'parent' => ['label' => 'Social Links', 'url' => route('admin.social-links.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.social-link.form')</div></div></div>
@endsection
