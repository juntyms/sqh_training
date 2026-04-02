<?php

namespace App\Http\Controllers;

use App\Services\ActivityService;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(Request $request, ActivityService $activityService)
    {
        $validated = $request->validate([
            'activity_type_id' => ['required', 'exists:activity_types,id'],
            'activity_status_id' => ['nullable', 'exists:activity_statuses,id'],
            'registration_link_mode_id' => ['nullable', 'exists:registration_link_modes,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['nullable', 'date', 'after_or_equal:start_datetime'],
            'venue' => ['nullable', 'string', 'max:255'],
            'training_provider' => ['nullable', 'string', 'max:255'],
            'registration_fee' => ['nullable', 'numeric', 'min:0'],
            'budget_amount' => ['nullable', 'numeric', 'min:0'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'requires_evaluation' => ['nullable', 'boolean'],
            'certificate_enabled' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],

            'registration_opens_at' => ['nullable', 'date'],
            'registration_closes_at' => ['nullable', 'date', 'after_or_equal:registration_opens_at'],
            'max_registrations' => ['nullable', 'integer', 'min:1'],
            'allow_public_registration' => ['nullable', 'boolean'],

            'provider_registration_link' => ['nullable', 'url'],
            'provider_registration_link_title' => ['nullable', 'string', 'max:255'],

            'custom_links' => ['nullable', 'array'],
            'custom_links.*.link_type_id' => ['required_with:custom_links', 'exists:link_types,id'],
            'custom_links.*.title' => ['nullable', 'string', 'max:255'],
            'custom_links.*.url' => ['required_with:custom_links', 'url'],
            'custom_links.*.description' => ['nullable', 'string'],
            'custom_links.*.is_default' => ['nullable', 'boolean'],
            'custom_links.*.is_active' => ['nullable', 'boolean'],

            'speakers' => ['nullable', 'array'],
            'speakers.*.speaker_id' => ['required_with:speakers', 'exists:speakers,id'],
            'speakers.*.topic' => ['nullable', 'string', 'max:255'],
            'speakers.*.speaking_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $validated['organizer_user_id'] = auth()->id();

        $activity = $activityService->create($validated);

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Activity created successfully.');
    }
}
