@extends('admin.layouts.app')
@section('title', 'Edit File')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit File', 'subtitle' => 'Update '.$fileManager->name, 'parent' => ['label' => 'File Manager', 'url' => route('admin.file-managers.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.file-manager.form', ['fileManager' => $fileManager])</div></div></div>
@endsection
