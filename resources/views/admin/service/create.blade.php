@extends('admin.layouts.app')

@section('title', 'Create Service')

@section('content')
<div class="container-fluid">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Create Service</h4>
                <span>Add a new service</span>
            </div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                <li class="breadcrumb-item active">Create</li>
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
                        @include('admin.service.form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection