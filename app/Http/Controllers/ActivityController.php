<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityStatus;
use App\Models\ActivityType;
use App\Models\Speaker;
use App\Services\ActivityService;
use Illuminate\Http\Request;


class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with(['type', 'status', 'organizer', 'activitySpeakers.speaker'])->latest()->get();

        return view('activities.index', compact('activities'));
    }

    public function speakersIndex()
    {
        $speakers = Speaker::with('activities')->orderBy('fullname')->get();

        return view('activities.speakers.index', compact('speakers'));
    }

    public function create()
    {
        $activityTypes = ActivityType::all();

        $activityStatus = ActivityStatus::pluck('name', 'id');

        return view('activities.create', compact('activityTypes', 'activityStatus'));
    }

    public function createSpeaker(Activity $activity)
    {
        $speakers = Speaker::orderBy('fullname')->get();
        $activity->load(['type', 'status', 'organizer', 'activitySpeakers.speaker']);

        return view('activities.speakers.create', compact('activity', 'speakers'));
    }

    public function storeSpeaker(Request $request, Activity $activity)
    {
        // Normalize empty speaker_id to null
        $request->merge([
            'speaker_id' => $request->input('speaker_id') ?: null,
        ]);

        // Conditional validation based on whether existing speaker is selected
        if ($request->input('speaker_id')) {
            $validated = $request->validate([
                'speaker_id' => ['required', 'exists:speakers,id'],
                'topic' => ['nullable', 'string', 'max:255'],
                'speaking_order' => ['nullable', 'integer', 'min:1'],
            ]);
        } else {
            $validated = $request->validate([
                'speaker_id' => ['nullable'],
                'new_speaker_fullname' => ['required', 'string', 'max:255'],
                'new_speaker_email' => ['nullable', 'email', 'max:255'],
                'new_speaker_mobile_no' => ['nullable', 'string', 'max:50'],
                'new_speaker_organization' => ['nullable', 'string', 'max:255'],
                'new_speaker_designation' => ['nullable', 'string', 'max:255'],
                'new_speaker_bio' => ['nullable', 'string'],
                'topic' => ['nullable', 'string', 'max:255'],
                'speaking_order' => ['nullable', 'integer', 'min:1'],
            ]);
        }

        // Determine speaker ID: use existing or create new
        if ($validated['speaker_id']) {
            $speakerId = $validated['speaker_id'];
        } else {
            $speaker = Speaker::create([
                'fullname' => $validated['new_speaker_fullname'],
                'email' => $validated['new_speaker_email'],
                'mobile_no' => $validated['new_speaker_mobile_no'],
                'organization' => $validated['new_speaker_organization'],
                'designation' => $validated['new_speaker_designation'],
                'bio' => $validated['new_speaker_bio'],
            ]);
            $speakerId = $speaker->id;
        }

        // Attach speaker to activity with additional details
        $activity->activitySpeakers()->updateOrCreate(
            [
                'activity_id' => $activity->id,
                'speaker_id' => $speakerId,
            ],
            [
                'topic' => $validated['topic'],
                'speaking_order' => $validated['speaking_order'],
            ]
        );

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Speaker added to activity successfully.');
    }

    public function edit(Activity $activity)
    {
        $activityTypes = ActivityType::all();
        $activityStatus = ActivityStatus::pluck('name', 'id');
        $activity->load(['type', 'status', 'organizer', 'activitySpeakers.speaker']);

        return view('activities.edit', compact('activity', 'activityTypes', 'activityStatus'));
    }

    public function update(Request $request, Activity $activity, ActivityService $activityService)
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

        $activityService->update($activity, $validated);

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Activity updated successfully.');
    }

    public function show(Activity $activity)
    {
        $activity->load(['type', 'status', 'organizer', 'activitySpeakers.speaker']);

        return view('activities.show', compact('activity'));
    }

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

    public function deleteSpeaker(Activity $activity, Speaker $speaker)
    {
        $activity->activitySpeakers()->where('speaker_id', $speaker->id)->delete();

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Speaker removed from activity successfully.');
    }
}
