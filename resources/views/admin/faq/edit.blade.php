@extends('admin.layouts.app')
@section('title', 'Edit FAQ')
@section('content')
<div class="container-fluid">@include('admin.components.page-header', ['title' => 'Edit FAQ', 'subtitle' => 'Update this question and answer', 'parent' => ['label' => 'FAQs', 'url' => route('admin.faqs.index')], 'active' => 'Edit'])<div class="card"><div class="card-body">@include('admin.faq.form', ['faq' => $faq])</div></div></div>
@endsection
