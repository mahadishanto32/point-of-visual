@extends('admin.layouts.app')
@section('title', 'Edit Social Link')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit Social Link', 'subtitle' => 'Update '.$socialLink->platform, 'parent' => ['label' => 'Social Links', 'url' => route('admin.social-links.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.social-link.form', ['socialLink' => $socialLink])</div></div></div>
@endsection
