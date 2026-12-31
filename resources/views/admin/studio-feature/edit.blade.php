@extends('admin.layouts.app')
@section('title', 'Edit Studio Feature')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit Studio Feature', 'subtitle' => 'Update '.$studioFeature->title, 'parent' => ['label' => 'Studio Features', 'url' => route('admin.studio-features.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.studio-feature.form', ['studioFeature' => $studioFeature])</div></div></div>
@endsection
