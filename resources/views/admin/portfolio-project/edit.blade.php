@extends('admin.layouts.app')
@section('title', 'Edit Portfolio Project')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit Portfolio Project', 'subtitle' => 'Update '.$portfolioProject->title, 'parent' => ['label' => 'Portfolio Projects', 'url' => route('admin.portfolio-projects.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.portfolio-project.form', ['portfolioProject' => $portfolioProject])</div></div></div>
@endsection
