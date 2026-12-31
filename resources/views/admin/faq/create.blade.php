@extends('admin.layouts.app')
@section('title', 'Create FAQ')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Create FAQ', 'subtitle' => 'Add a question and answer', 'parent' => ['label' => 'FAQs', 'url' => route('admin.faqs.index')], 'active' => 'Create'])<div class="card"><div class="card-body">@include('admin.faq.form')</div></div></div>
@endsection
