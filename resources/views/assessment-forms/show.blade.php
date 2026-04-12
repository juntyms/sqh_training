@extends('layouts.app')

@section('title', 'Assessment Form Details')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>{{ $assessmentForm->title }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assessment-forms.index') }}">Assessment Forms</a></li>
                <li class="breadcrumb-item active">{{ $assessmentForm->title }}</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header with-border">
                    <h3 class="card-title">Form Details</h3>
                    <div class="card-tools">
                        <a href="{{ route('assessment-forms.edit', $assessmentForm) }}" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('assessment-forms.duplicate', $assessmentForm) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('POST')
                            <button type="submit" class="btn btn-secondary btn-sm"
                                onclick="return confirm('Are you sure you want to duplicate this form?')">
                                <i class="fa fa-copy"></i> Duplicate
                            </button>
                        </form>
                        @if (!$assessmentForm->submissions()->exists())
                            <form action="{{ route('assessment-forms.destroy', $assessmentForm) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this form?')">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">Activity:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->activity->title ?? 'N/A' }}</dd>

                        <dt class="col-sm-3">Title:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->title }}</dd>

                        <dt class="col-sm-3">Description:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->description ?? 'No description' }}</dd>

                        <dt class="col-sm-3">Status:</dt>
                        <dd class="col-sm-9">
                            @if ($assessmentForm->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Created By:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->createdBy->firstname ?? '' }}
                            {{ $assessmentForm->createdBy->lastname ?? '' }}</dd>

                        <dt class="col-sm-3">Created At:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->created_at->format('M d, Y H:i') }}</dd>

                        <dt class="col-sm-3">Total Questions:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->questions->count() }}</dd>

                        <dt class="col-sm-3">Total Submissions:</dt>
                        <dd class="col-sm-9">{{ $assessmentForm->submissions->count() }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header with-border">
                    <h3 class="card-title">Questions</h3>
                </div>
                <div class="card-body">
                    @forelse($assessmentForm->questions->sortBy('sort_order') as $index => $question)
                        <div class="question-item mb-4">
                            <h5>Question {{ $index + 1 }}</h5>
                            <p><strong>Type:</strong> {{ $question->questionType->name }}</p>
                            <p><strong>Question:</strong> {{ $question->question_text }}</p>
                            <p><strong>Required:</strong> {{ $question->is_required ? 'Yes' : 'No' }}</p>

                            @if ($question->options->count() > 0)
                                <p><strong>Options:</strong></p>
                                <ul>
                                    @foreach ($question->options->sortBy('sort_order') as $option)
                                        <li>{{ $option->option_text }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if (!$loop->last)
                            <hr>
                        @endif
                    @empty
                        <p class="text-muted">No questions found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header with-border">
                    <h3 class="card-title">Quick Stats</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fa fa-question-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Questions</span>
                                    <span class="info-box-number">{{ $assessmentForm->questions->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fa fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Submissions</span>
                                    <span class="info-box-number">{{ $assessmentForm->submissions->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($assessmentForm->submissions->count() > 0)
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Recent Submissions</h3>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach ($assessmentForm->submissions->take(5) as $submission)
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $submission->staff->firstname ?? '' }}
                                                {{ $submission->staff->lastname ?? '' }}</strong>
                                            <br>
                                            <small
                                                class="text-muted">{{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y H:i') : 'Not submitted' }}</small>
                                        </div>
                                        <div>
                                            @if ($submission->overall_rating)
                                                <span
                                                    class="badge badge-primary">{{ $submission->overall_rating }}/5</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
@stop
