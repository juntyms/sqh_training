@extends('layouts.app')

@section('title', 'Speakers')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Speakers</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item active">Speakers</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">All Speakers</h3>
                    <div class="card-tools pull-right">
                        <a href="{{ route('speakers.create') }}" class="btn btn-success btn-sm">
                            <i class="fa fa-plus"></i> Add New Speaker
                        </a>
                        <a href="{{ route('activities.index') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-arrow-left"></i> Back to Activities
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if ($speakers->count())
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Organization</th>
                                        <th>Designation</th>
                                        <th>Activities</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($speakers as $speaker)
                                        <tr>
                                            <td>{{ $speaker->fullname }}</td>
                                            <td>{{ $speaker->email ?: 'N/A' }}</td>
                                            <td>{{ $speaker->mobile_no ?: 'N/A' }}</td>
                                            <td>{{ $speaker->organization ?: 'N/A' }}</td>
                                            <td>{{ $speaker->designation ?: 'N/A' }}</td>
                                            <td>
                                                @if ($speaker->activities->count())
                                                    <span
                                                        class="badge badge-info">{{ $speaker->activities->count() }}</span>
                                                @else
                                                    <span class="text-muted">None</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('speakers.edit', $speaker) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            No speakers have been created yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
