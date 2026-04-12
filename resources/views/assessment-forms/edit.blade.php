@extends('layouts.app')

@section('title', 'Edit Assessment Form')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Assessment Form</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('assessment-forms.index') }}">Assessment Forms</a></li>
                <li class="breadcrumb-item"><a
                        href="{{ route('assessment-forms.show', $assessmentForm) }}">{{ $assessmentForm->title }}</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('assessment-forms.update', $assessmentForm) }}" method="POST" id="assessment-form">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Form Details</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h5><i class="icon fas fa-ban"></i> Alert!</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="activity_id">Activity <span class="text-danger">*</span></label>
                                    <select class="form-control @error('activity_id') is-invalid @enderror" id="activity_id"
                                        name="activity_id" required>
                                        <option value="">-- Select Activity --</option>
                                        @foreach ($activities as $activity)
                                            <option value="{{ $activity->id }}"
                                                {{ old('activity_id', $assessmentForm->activity_id) == $activity->id ? 'selected' : '' }}>
                                                {{ $activity->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('activity_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Form Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="title" name="title" value="{{ old('title', $assessmentForm->title) }}"
                                        placeholder="Enter form title" required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="3" placeholder="Enter form description">{{ old('description', $assessmentForm->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                    value="1" {{ old('is_active', $assessmentForm->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    Active (Form will be available for submissions)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Questions</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-primary btn-sm" id="add-question">
                                <i class="fa fa-plus"></i> Add Question
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="questions-container">
                            @foreach ($assessmentForm->questions->sortBy('sort_order') as $index => $question)
                                <div class="question-item card mb-3" data-index="{{ $index }}">
                                    <div class="card-header">
                                        <h5 class="card-title">Question {{ $index + 1 }}</h5>
                                        <button type="button" class="btn btn-danger btn-sm remove-question">
                                            <i class="fa fa-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Question Type</label>
                                                    <select class="form-control question-type"
                                                        name="questions[{{ $index }}][question_type_id]" required>
                                                        <option value="">-- Select Type --</option>
                                                        @foreach ($questionTypes as $type)
                                                            <option value="{{ $type->id }}"
                                                                {{ $question->question_type_id == $type->id ? 'selected' : '' }}>
                                                                {{ $type->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            name="questions[{{ $index }}][is_required]"
                                                            value="1" {{ $question->is_required ? 'checked' : '' }}>
                                                        <label class="custom-control-label">Required</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Question Text</label>
                                            <textarea class="form-control" name="questions[{{ $index }}][question_text]" rows="2"
                                                placeholder="Enter your question" required>{{ $question->question_text }}</textarea>
                                        </div>
                                        <div class="options-container"
                                            style="{{ in_array($question->question_type_id, [2, 3]) ? '' : 'display: none;' }}">
                                            <label>Options</label>
                                            <div class="options-list">
                                                @foreach ($question->options->sortBy('sort_order') as $optionIndex => $option)
                                                    <div class="input-group mb-2">
                                                        <input type="text" class="form-control"
                                                            name="questions[{{ $index }}][options][{{ $optionIndex }}][option_text]"
                                                            value="{{ $option->option_text }}" placeholder="Option text"
                                                            required>
                                                        <div class="input-group-append">
                                                            <button type="button" class="btn btn-danger remove-option">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-secondary btn-sm add-option mt-2">
                                                <i class="fa fa-plus"></i> Add Option
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Assessment Form</button>
                        <a href="{{ route('assessment-forms.show', $assessmentForm) }}"
                            class="btn btn-default">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        let questionIndex = {{ $assessmentForm->questions->count() }};

        $(document).ready(function() {
            // Initialize existing questions
            $('.question-type').each(function() {
                const $container = $(this).closest('.question-item').find('.options-container');
                const questionType = $(this).val();

                if (questionType == 2 || questionType == 3) {
                    $container.show();
                } else {
                    $container.hide();
                }
            });

            $('#add-question').click(function() {
                addQuestion();
            });
        });

        function addQuestion() {
            const questionHtml = `
                <div class="question-item card mb-3" data-index="${questionIndex}">
                    <div class="card-header">
                        <h5 class="card-title">Question ${questionIndex + 1}</h5>
                        <button type="button" class="btn btn-danger btn-sm remove-question">
                            <i class="fa fa-trash"></i> Remove
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Question Type</label>
                                    <select class="form-control question-type" name="questions[${questionIndex}][question_type_id]" required>
                                        <option value="">-- Select Type --</option>
                                        @foreach ($questionTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="questions[${questionIndex}][is_required]" value="1" checked>
                                        <label class="custom-control-label">Required</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Question Text</label>
                            <textarea class="form-control" name="questions[${questionIndex}][question_text]" rows="2" placeholder="Enter your question" required></textarea>
                        </div>
                        <div class="options-container" style="display: none;">
                            <label>Options</label>
                            <div class="options-list">
                                <!-- Options will be added here -->
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm add-option mt-2">
                                <i class="fa fa-plus"></i> Add Option
                            </button>
                        </div>
                    </div>
                </div>
            `;

            $('#questions-container').append(questionHtml);
            questionIndex++;
        }

        $(document).on('change', '.question-type', function() {
            const $container = $(this).closest('.question-item').find('.options-container');
            const questionType = $(this).val();

            if (questionType == 2 || questionType == 3) {
                $container.show();
            } else {
                $container.hide();
            }
        });

        $(document).on('click', '.add-option', function() {
            const $optionsList = $(this).siblings('.options-list');
            const optionIndex = $optionsList.children().length;
            const questionIndex = $(this).closest('.question-item').data('index');

            const optionHtml = `
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="questions[${questionIndex}][options][${optionIndex}][option_text]" placeholder="Option text" required>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger remove-option">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;

            $optionsList.append(optionHtml);
        });

        $(document).on('click', '.remove-option', function() {
            $(this).closest('.input-group').remove();
        });

        $(document).on('click', '.remove-question', function() {
            $(this).closest('.question-item').remove();
            updateQuestionNumbers();
        });

        function updateQuestionNumbers() {
            $('.question-item').each(function(index) {
                $(this).find('.card-title').text(`Question ${index + 1}`);
            });
        }
    </script>
@stop
