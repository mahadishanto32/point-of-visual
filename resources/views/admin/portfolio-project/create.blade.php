@extends('admin.layouts.app')
@section('title', 'Create Portfolio Project')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create Portfolio Project', 'subtitle' => 'Add a new project', 'parent' => ['label' => 'Portfolio Projects', 'url' => route('admin.portfolio-projects.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.portfolio-project.form')</div></div></div>
@endsection
