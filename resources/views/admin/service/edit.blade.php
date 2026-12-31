@extends('admin.layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Edit Service</h4>
                <span>Update "{{ $service->title }}"</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Service Details</h4>
                </div>
                <div class="card-body">
                    <div class="basic-form">
                        @include('admin.service.form', ['service' => $service])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection