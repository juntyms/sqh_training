@extends('layouts.app')

@section('title', 'Assessment Forms')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Assessment Forms</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item active">Assessment Forms</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header with-border">
                    <h3 class="card-title">All Assessment Forms</h3>
                    <div class="card-tools pull-right">
                        <a href="{{ route('assessment-forms.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Create Assessment Form
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h5><i class="icon fas fa-check"></i> Success!</h5>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h5><i class="icon fas fa-ban"></i> Error!</h5>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Activity</th>
                                    <th>Questions</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($forms as $form)
                                    <tr>
                                        <td>
                                            <a href="{{ route('assessment-forms.show', $form) }}">
                                                {{ $form->title }}
                                            </a>
                                        </td>
                                        <td>{{ $form->activity->title ?? 'N/A' }}</td>
                                        <td>{{ $form->questions->count() }}</td>
                                        <td>
                                            @if ($form->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $form->createdBy->firstname ?? '' }} {{ $form->createdBy->lastname ?? '' }}
                                        </td>
                                        <td>{{ $form->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('assessment-forms.show', $form) }}"
                                                    class="btn btn-info btn-sm" title="View">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('assessment-forms.edit', $form) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('assessment-forms.duplicate', $form) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to duplicate this form?')">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-secondary btn-sm"
                                                        title="Duplicate">
                                                        <i class="fa fa-copy"></i>
                                                    </button>
                                                </form>
                                                @if (!$form->submissions()->exists())
                                                    <form action="{{ route('assessment-forms.destroy', $form) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this form?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No assessment forms found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($forms->hasPages())
                        <div class="card-footer">
                            {{ $forms->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        // Optional: Add any JavaScript for form enhancements
    </script>
@stop
