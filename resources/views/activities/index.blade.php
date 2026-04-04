@extends('layouts.app')

@section('title', 'Activities')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>All Activities</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item" class="active">Activities</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header with-border">
                    <h3 class="card-title">All Activities</h3>
                    <div class="card-tools pull-right">
                        <a href="{{ route('activities.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Create New Activity
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($activities->count() > 0)
                        <div class="row">
                            @foreach ($activities as $activity)
                                <div class="col-md-4 col-sm-6 col-xs-12">
                                    <div class="card card-widget widget-user">
                                        <div
                                            class="widget-user-header bg-{{ $activity->status ? ($activity->status->name === 'Active' ? 'green' : 'yellow') : 'gray' }}">
                                            <h3 class="widget-user-username">{{ $activity->title }}</h3>
                                            <h5 class="widget-user-desc">{{ $activity->type->name ?? 'N/A' }}</h5>
                                        </div>

                                        <div class="card-footer">
                                            <div class="row">
                                                <div class="col-sm-4 border-right">
                                                    <div class="description-block">
                                                        <h5 class="description-header">
                                                            {{ $activity->start_datetime ? $activity->start_datetime->format('M d, Y') : 'N/A' }}
                                                        </h5>
                                                        <span class="description-text">START DATE</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 border-right">
                                                    <div class="description-block">
                                                        <h5 class="description-header">
                                                            {{ $activity->end_datetime ? $activity->end_datetime->format('M d, Y') : 'N/A' }}
                                                        </h5>
                                                        <span class="description-text">END DATE</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="description-block">
                                                        <h5 class="description-header">{{ $activity->venue ?: 'N/A' }}</h5>
                                                        <span class="description-text">VENUE</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 10px;">
                                                <div class="col-sm-12">
                                                    @if ($activity->activitySpeakers->count())
                                                        <p class="text-bold">Speakers:</p>
                                                        <ul class="list-unstyled" style="margin-bottom: 10px;">
                                                            @foreach ($activity->activitySpeakers as $activitySpeaker)
                                                                <li>
                                                                    {{ $activitySpeaker->speaker?->fullname ?? 'Unknown Speaker' }}
                                                                    @if ($activitySpeaker->topic)
                                                                        <small class="text-muted">-
                                                                            {{ $activitySpeaker->topic }}</small>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-muted" style="margin-bottom: 10px;">No speakers
                                                            assigned.</p>
                                                    @endif
                                                    <p class="text-bold">Description :</p>
                                                    <p class="text-muted" style="margin-bottom: 10px;">
                                                        {{ Str::limit($activity->description ?: 'No description available.', 100) }}
                                                    </p>
                                                    <div class="text-center">
                                                        <a href="{{ route('activities.show', $activity) }}"
                                                            class="btn btn-default btn-sm">
                                                            <i class="fa fa-eye"></i> View Details
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center">
                            <div class="alert alert-info">
                                <h4><i class="icon fa fa-info"></i> No Activities Found</h4>
                                There are no activities to display. <a href="{{ route('activities.create') }}">Create your
                                    first activity</a>.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .widget-user .widget-user-header {
            padding: 20px;
            border-top-right-radius: 3px;
            border-top-left-radius: 3px;
        }

        .widget-user .widget-user-username {
            margin-bottom: 5px;
        }

        .widget-user .widget-user-desc {
            margin-top: 0;
        }

        .widget-user .widget-user-image>img {
            width: 90px;
            height: 90px;
            border: 3px solid #fff;
        }

        .widget-user .card-footer {
            padding-top: 30px;
        }

        .description-block {
            margin-bottom: 0;
        }

        .description-block>.description-header {
            margin: 0;
            padding: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .description-block>.description-text {
            text-transform: uppercase;
            font-size: 12px;
        }
    </style>
@stop
