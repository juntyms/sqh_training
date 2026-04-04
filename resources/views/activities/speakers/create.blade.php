@extends('layouts.app')

@section('title', 'Add Speaker')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Add Speaker</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('activities.show', $activity) }}">Event Details</a></li>
                <li class="breadcrumb-item active">Add Speaker</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card card-default">
                <div class="card-header with-border">
                    <h3 class="card-title">Add Speaker to {{ $activity->title }}</h3>
                    <div class="card-tools pull-right">
                        <a href="{{ route('activities.show', $activity) }}" class="btn btn-default btn-sm">
                            <i class="fa fa-arrow-left"></i> Back to Activity
                        </a>
                    </div>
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

                    {!! html()->form('POST', route('activities.speakers.store', $activity))->class('form-horizontal')->open() !!}
                    <div class="form-group">
                        {!! html()->label('Choose Existing Speaker', 'speaker_id')->class('control-label') !!}
                        {!! html()->select('speaker_id', $speakers->pluck('fullname', 'id')->prepend('Select existing speaker (optional)', ''), null)->class('form-control') !!}
                        <small class="form-text text-muted">Leave blank to create a new speaker below.</small>
                    </div>

                    <div class="form-group">
                        {!! html()->label('New Speaker Full Name', 'new_speaker_fullname')->class('control-label') !!}
                        {!! html()->text('new_speaker_fullname', null)->class('form-control')->placeholder('Enter full name if not listed') !!}
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! html()->label('New Speaker Email', 'new_speaker_email')->class('control-label') !!}
                                {!! html()->email('new_speaker_email', null)->class('form-control')->placeholder('Enter email') !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! html()->label('New Speaker Phone', 'new_speaker_mobile_no')->class('control-label') !!}
                                {!! html()->text('new_speaker_mobile_no', null)->class('form-control')->placeholder('Enter mobile number') !!}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! html()->label('Organization', 'new_speaker_organization')->class('control-label') !!}
                                {!! html()->text('new_speaker_organization', null)->class('form-control')->placeholder('Enter organization') !!}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {!! html()->label('Designation', 'new_speaker_designation')->class('control-label') !!}
                                {!! html()->text('new_speaker_designation', null)->class('form-control')->placeholder('Enter designation') !!}
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        {!! html()->label('Bio', 'new_speaker_bio')->class('control-label') !!}
                        {!! html()->textarea('new_speaker_bio', null)->class('form-control')->rows(3)->placeholder('Enter speaker bio') !!}
                    </div>

                    <div class="form-group">
                        {!! html()->label('Topic', 'topic')->class('control-label') !!}
                        {!! html()->text('topic', null)->class('form-control')->placeholder('Enter speaker topic') !!}
                    </div>

                    <div class="form-group">
                        {!! html()->label('Speaking Order', 'speaking_order')->class('control-label') !!}
                        {!! html()->number('speaking_order', null, 1)->class('form-control')->placeholder('Enter speaking order') !!}
                    </div>

                    <div class="form-group">
                        {!! html()->submit('Attach Speaker')->class('btn btn-success') !!}
                        <a href="{{ route('activities.show', $activity) }}" class="btn btn-default">Cancel</a>
                    </div>
                    {!! html()->form()->close() !!}
                </div>
            </div>
        </div>
    </div>
@stop
