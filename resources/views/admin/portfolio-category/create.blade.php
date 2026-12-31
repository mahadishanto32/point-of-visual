@extends('admin.layouts.app')
@section('title', 'Create Portfolio Category')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Create Portfolio Category', 'subtitle' => 'Add a new category', 'parent' => ['label' => 'Portfolio Categories', 'url' => route('admin.portfolio-categories.index')], 'active' => 'Create'])
    <div class="card"><div class="card-body">@include('admin.portfolio-category.form')</div></div>
</div>
@endsection
