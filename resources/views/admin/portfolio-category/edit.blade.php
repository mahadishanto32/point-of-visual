@extends('admin.layouts.app')
@section('title', 'Edit Portfolio Category')
@section('content')
<div class="container-fluid">
    @include('admin.components.page-header', ['title' => 'Edit Portfolio Category', 'subtitle' => 'Update '.$portfolioCategory->name, 'parent' => ['label' => 'Portfolio Categories', 'url' => route('admin.portfolio-categories.index')], 'active' => 'Edit'])
    <div class="card"><div class="card-body">@include('admin.portfolio-category.form', ['portfolioCategory' => $portfolioCategory])</div></div>
</div>
@endsection
