@extends('layouts.app')

@section('title', 'Edit Speaker')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Speaker</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('speakers.index') }}">Speakers</a></li>
                <li class="breadcrumb-item active">Edit Speaker</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Edit Speaker</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {!! html()->form('PUT', route('speakers.update', $speaker))->class('form-horizontal')->open() !!}
                    @include('activities.speakers.form')
                    <div class="form-group">
                        {!! html()->submit('Update Speaker')->class('btn btn-success') !!}
                        <a href="{{ route('speakers.index') }}" class="btn btn-default">Cancel</a>
                    </div>
                    {!! html()->form()->close() !!}
                </div>
            </div>
        </div>
    </div>
@stop
