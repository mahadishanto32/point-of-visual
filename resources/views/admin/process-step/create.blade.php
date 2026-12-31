@extends('admin.layouts.app')
@section('title', 'Create Process Step')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create Process Step', 'subtitle' => 'Add a workflow step', 'parent' => ['label' => 'Process Steps', 'url' => route('admin.process-steps.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.process-step.form')</div></div></div>
@endsection
