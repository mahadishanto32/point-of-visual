@extends('admin.layouts.app')
@section('title', 'Upload File')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Upload File', 'subtitle' => 'Add an asset to the file manager', 'parent' => ['label' => 'File Manager', 'url' => route('admin.file-managers.index')], 'active' => 'Upload'])<div class="card"><div class="card-body">@include('admin.file-manager.form')</div></div></div>
@endsection
