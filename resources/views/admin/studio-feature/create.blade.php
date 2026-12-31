@extends('admin.layouts.app')
@section('title', 'Create Studio Feature')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create Studio Feature', 'subtitle' => 'Add a studio benefit', 'parent' => ['label' => 'Studio Features', 'url' => route('admin.studio-features.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.studio-feature.form')</div></div></div>
@endsection
