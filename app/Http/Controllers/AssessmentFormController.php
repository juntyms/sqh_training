<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\EvaluationForm;
use App\Models\EvaluationQuestion;
use App\Models\QuestionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentFormController extends Controller
{
    public function index()
    {
        $forms = EvaluationForm::with(['activity', 'createdBy', 'questions'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('assessment-forms.index', compact('forms'));
    }

    public function create()
    {


        $activities = Activity::where('requires_evaluation', 1)
            ->where('activity_status_id', '!=', 4) // Assuming status 4 is completed
            ->where('activity_status_id', '!=', 5) // Assuming status 5 is cancelled
            ->orderBy('title')
            ->get();



        $questionTypes = QuestionType::all();

        return view('assessment-forms.create', compact('activities', 'questionTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'questions' => 'required|array|min:1',
            'questions.*.question_type_id' => 'required|exists:question_types,id',
            'questions.*.question_text' => 'required|string',
            'questions.*.is_required' => 'boolean',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
        ]);

        $form = EvaluationForm::create([
            'activity_id' => $request->activity_id,
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'created_by' => Auth::id(),
        ]);

        // Create questions
        foreach ($request->questions as $index => $questionData) {
            $question = EvaluationQuestion::create([
                'evaluation_form_id' => $form->id,
                'question_type_id' => $questionData['question_type_id'],
                'question_text' => $questionData['question_text'],
                'is_required' => $questionData['is_required'] ?? true,
                'sort_order' => $index + 1,
            ]);

            // Create options for multiple choice questions
            if (isset($questionData['options']) && is_array($questionData['options'])) {
                foreach ($questionData['options'] as $optionIndex => $option) {
                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'option_value' => $option['option_text'], // Use text as value
                        'sort_order' => $optionIndex + 1,
                    ]);
                }
            }
        }

        return redirect()->route('assessment-forms.index')
            ->with('success', 'Assessment form created successfully!');
    }

    public function show(EvaluationForm $assessmentForm)
    {
        $assessmentForm->load(['activity', 'createdBy', 'questions.options', 'questions.questionType']);

        return view('assessment-forms.show', compact('assessmentForm'));
    }

    public function edit(EvaluationForm $assessmentForm)
    {
        $activities = Activity::where('requires_evaluation', true)
            ->orderBy('title')
            ->get();

        $questionTypes = QuestionType::all();

        $assessmentForm->load(['questions.options', 'questions.questionType']);

        return view('assessment-forms.edit', compact('assessmentForm', 'activities', 'questionTypes'));
    }

    public function update(Request $request, EvaluationForm $assessmentForm)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'questions' => 'required|array|min:1',
            'questions.*.question_type_id' => 'required|exists:question_types,id',
            'questions.*.question_text' => 'required|string',
            'questions.*.is_required' => 'boolean',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
        ]);

        $assessmentForm->update([
            'activity_id' => $request->activity_id,
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        // Delete existing questions and their options
        $assessmentForm->questions()->delete();

        // Create new questions
        foreach ($request->questions as $index => $questionData) {
            $question = EvaluationQuestion::create([
                'evaluation_form_id' => $assessmentForm->id,
                'question_type_id' => $questionData['question_type_id'],
                'question_text' => $questionData['question_text'],
                'is_required' => $questionData['is_required'] ?? true,
                'sort_order' => $index + 1,
            ]);

            // Create options for multiple choice questions
            if (isset($questionData['options']) && is_array($questionData['options'])) {
                foreach ($questionData['options'] as $optionIndex => $option) {
                    $question->options()->create([
                        'option_text' => $option['option_text'],
                        'option_value' => $option['option_text'],
                        'sort_order' => $optionIndex + 1,
                    ]);
                }
            }
        }

        return redirect()->route('assessment-forms.index')
            ->with('success', 'Assessment form updated successfully!');
    }

    public function destroy(EvaluationForm $assessmentForm)
    {
        // Check if form has submissions
        if ($assessmentForm->submissions()->exists()) {
            return redirect()->route('assessment-forms.index')
                ->with('error', 'Cannot delete form that has submissions.');
        }

        $assessmentForm->delete();

        return redirect()->route('assessment-forms.index')
            ->with('success', 'Assessment form deleted successfully!');
    }

    public function duplicate(EvaluationForm $assessmentForm)
    {
        $newForm = EvaluationForm::create([
            'activity_id' => $assessmentForm->activity_id,
            'title' => $assessmentForm->title . ' (Copy)',
            'description' => $assessmentForm->description,
            'is_active' => false, // Start as inactive
            'created_by' => Auth::id(),
        ]);

        // Duplicate questions
        foreach ($assessmentForm->questions as $question) {
            $newQuestion = EvaluationQuestion::create([
                'evaluation_form_id' => $newForm->id,
                'question_type_id' => $question->question_type_id,
                'question_text' => $question->question_text,
                'is_required' => $question->is_required,
                'sort_order' => $question->sort_order,
            ]);

            // Duplicate options
            foreach ($question->options as $option) {
                $newQuestion->options()->create([
                    'option_text' => $option->option_text,
                    'option_value' => $option->option_value,
                    'sort_order' => $option->sort_order,
                ]);
            }
        }

        return redirect()->route('assessment-forms.index')
            ->with('success', 'Assessment form duplicated successfully!');
    }
}
