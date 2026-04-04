@extends('layouts.app')

@section('title', 'Edit Event')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Event</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('activities.index') }}">Events</a></li>
                <li class="breadcrumb-item" class="active">Edit Event</li>
            </ol>
        </div>
    </div>
@stop

@section('content')

    <div class="container-fluid">

        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">Event Details</h3>

            </div>

            {{ html()->modelForm($activity, 'PUT')->route('activities.update', $activity->id)->open() }}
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

                @include('activities._form')

            </div>

            <div class="card-footer">
                {!! html()->submit('Update Event')->class('btn btn-primary') !!}
                <a href="{{ route('activities.show', $activity) }}" class="btn btn-default">Cancel</a>
            </div>
            {!! html()->closeModelForm() !!}

        </div>
    </div>

@stop

@section('js')
    <script>
        // Optional: Add any JavaScript for form enhancements
    </script>
@stop
