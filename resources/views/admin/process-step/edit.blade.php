@extends('admin.layouts.app')
@section('title', 'Edit Process Step')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit Process Step', 'subtitle' => 'Update '.$processStep->title, 'parent' => ['label' => 'Process Steps', 'url' => route('admin.process-steps.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.process-step.form', ['processStep' => $processStep])</div></div></div>
@endsection
