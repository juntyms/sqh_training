@extends('layouts.app')

@section('title', 'Event Details')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>
                {{ $activity->title }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item" class="active">Event Details</li>
            </ol>
        </div>
    </div>
    </ol>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-header with-border">
                    <h3 class="card-title">Event Information</h3>
                    <div class="card-tools pull-right">
                        <a href="{{ route('activities.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-arrow-left"></i> Back to Activities
                        </a>
                        <a href="{{ route('activities.speakers.create', $activity) }}" class="btn btn-success btn-sm">
                            <i class="fa fa-user-plus"></i> Add Speaker
                        </a>
                        <a href="{{ route('activities.edit', $activity) }}" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit Activity
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 200px;">Type</th>
                                    <td>
                                        <span class="badge badge-primary">{{ $activity->type->name ?? 'N/A' }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Title</th>
                                    <td><strong>{{ $activity->title }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td>{{ $activity->description ?: 'No description provided.' }}</td>
                                </tr>
                                <tr>
                                    <th>Start Date & Time</th>
                                    <td>
                                        @if ($activity->start_datetime)
                                            <i class="fa fa-calendar"></i>
                                            {{ $activity->start_datetime->format('l, F j, Y') }}<br>
                                            <i class="fa fa-clock-o"></i> {{ $activity->start_datetime->format('g:i A') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>End Date & Time</th>
                                    <td>
                                        @if ($activity->end_datetime)
                                            <i class="fa fa-calendar"></i>
                                            {{ $activity->end_datetime->format('l, F j, Y') }}<br>
                                            <i class="fa fa-clock-o"></i> {{ $activity->end_datetime->format('g:i A') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Venue</th>
                                    <td>
                                        @if ($activity->venue)
                                            <i class="fa fa-map-marker"></i> {{ $activity->venue }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Training Provider</th>
                                    <td>{{ $activity->training_provider ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Registration Fee</th>
                                    <td>
                                        @if ($activity->registration_fee)
                                            <span
                                                class="text-success"><strong>${{ number_format($activity->registration_fee, 2) }}</strong></span>
                                        @else
                                            <span class="text-info"><strong>Free</strong></span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Budget Amount</th>
                                    <td>
                                        @if ($activity->budget_amount)
                                            <span
                                                class="text-primary"><strong>${{ number_format($activity->budget_amount, 2) }}</strong></span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Max Participants</th>
                                    <td>
                                        @if ($activity->max_participants)
                                            <span class="badge badge-info">{{ $activity->max_participants }}</span>
                                        @else
                                            <span class="text-muted">Unlimited</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Requires Evaluation</th>
                                    <td>
                                        @if ($activity->requires_evaluation)
                                            <span class="label label-success">Yes</span>
                                        @else
                                            <span class="label label-default">No</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Certificate Enabled</th>
                                    <td>
                                        @if ($activity->certificate_enabled)
                                            <span class="label label-success">Yes</span>
                                        @else
                                            <span class="label label-default">No</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if ($activity->status)
                                            @if ($activity->status->name === 'Active')
                                                <span class="label label-success">{{ $activity->status->name }}</span>
                                            @elseif($activity->status->name === 'Draft')
                                                <span class="label label-warning">{{ $activity->status->name }}</span>
                                            @elseif($activity->status->name === 'Cancelled')
                                                <span class="label label-danger">{{ $activity->status->name }}</span>
                                            @else
                                                <span class="label label-default">{{ $activity->status->name }}</span>
                                            @endif
                                        @else
                                            <span class="label label-default">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Organizer</th>
                                    <td>
                                        @if ($activity->organizer)
                                            <i class="fa fa-user"></i> {{ $activity->organizer->name }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Notes</th>
                                    <td>{{ $activity->notes ?: 'No additional notes.' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if ($activity->activitySpeakers->count())
                        <div class="mt-4">
                            <h4>Assigned Speakers</h4>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Speaker</th>
                                            <th>Topic</th>
                                            <th>Order</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($activity->activitySpeakers as $activitySpeaker)
                                            <tr>
                                                <td>{{ $activitySpeaker->speaker->fullname ?? 'Unknown speaker' }}</td>
                                                <td>{{ $activitySpeaker->topic ?: 'N/A' }}</td>
                                                <td>{{ $activitySpeaker->speaking_order ?: '-' }}</td>
                                                <td>
                                                    <form
                                                        action="{{ route('activities.speakers.delete', ['activity' => $activity, 'speaker' => $activitySpeaker->speaker]) }}"
                                                        method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Are you sure you want to remove this speaker?')">
                                                            <i class="fa fa-trash"></i> Remove
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('activities.index') }}" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Back to Activities
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
