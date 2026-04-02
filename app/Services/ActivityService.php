<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityRegistrationPage;
use App\Models\LinkType;
use App\Models\RegistrationLinkMode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ActivityService
{
    public function create(array $data): Activity
    {
        return DB::transaction(function () use ($data) {
            $activity = Activity::create([
                'activity_type_id' => $data['activity_type_id'],
                'activity_status_id' => $data['activity_status_id'] ?? null,
                'registration_link_mode_id' => $data['registration_link_mode_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'start_datetime' => $data['start_datetime'],
                'end_datetime' => $data['end_datetime'] ?? null,
                'venue' => $data['venue'] ?? null,
                'training_provider' => $data['training_provider'] ?? null,
                'organizer_user_id' => $data['organizer_user_id'] ?? null,
                'registration_fee' => $data['registration_fee'] ?? 0,
                'budget_amount' => $data['budget_amount'] ?? 0,
                'max_participants' => $data['max_participants'] ?? null,
                'requires_evaluation' => $data['requires_evaluation'] ?? true,
                'certificate_enabled' => $data['certificate_enabled'] ?? true,
                'notes' => $data['notes'] ?? null,
            ]);

            $registrationMode = $activity->registrationLinkMode?->name;

            if ($registrationMode === 'System Generated') {
                $registrationPage = $this->createRegistrationPage($activity, $data);
                $this->createSystemRegistrationLink($activity, $registrationPage->slug);
            }

            if ($registrationMode === 'Custom Provider Link' && !empty($data['provider_registration_link'])) {
                $this->createCustomRegistrationLink(
                    $activity,
                    $data['provider_registration_link'],
                    $data['provider_registration_link_title'] ?? 'Provider Registration Link',
                    true
                );
            }

            if (!empty($data['custom_links']) && is_array($data['custom_links'])) {
                $this->storeCustomLinks($activity, $data['custom_links']);
            }

            if (!empty($data['speakers']) && is_array($data['speakers'])) {
                $this->attachSpeakers($activity, $data['speakers']);
            }

            return $activity->load([
                'type',
                'status',
                'registrationLinkMode',
                'registrationPage',
                'links.linkType',
                'activitySpeakers.speaker',
            ]);
        });
    }

    public function update(Activity $activity, array $data): Activity
    {
        return DB::transaction(function () use ($activity, $data) {
            $activity->update([
                'activity_type_id' => $data['activity_type_id'] ?? $activity->activity_type_id,
                'activity_status_id' => $data['activity_status_id'] ?? $activity->activity_status_id,
                'registration_link_mode_id' => $data['registration_link_mode_id'] ?? $activity->registration_link_mode_id,
                'title' => $data['title'] ?? $activity->title,
                'description' => $data['description'] ?? $activity->description,
                'start_datetime' => $data['start_datetime'] ?? $activity->start_datetime,
                'end_datetime' => $data['end_datetime'] ?? $activity->end_datetime,
                'venue' => $data['venue'] ?? $activity->venue,
                'training_provider' => $data['training_provider'] ?? $activity->training_provider,
                'organizer_user_id' => $data['organizer_user_id'] ?? $activity->organizer_user_id,
                'registration_fee' => $data['registration_fee'] ?? $activity->registration_fee,
                'budget_amount' => $data['budget_amount'] ?? $activity->budget_amount,
                'max_participants' => $data['max_participants'] ?? $activity->max_participants,
                'requires_evaluation' => $data['requires_evaluation'] ?? $activity->requires_evaluation,
                'certificate_enabled' => $data['certificate_enabled'] ?? $activity->certificate_enabled,
                'notes' => $data['notes'] ?? $activity->notes,
            ]);

            if (array_key_exists('replace_links', $data) && $data['replace_links'] === true) {
                $activity->links()->delete();
            }

            if (array_key_exists('replace_speakers', $data) && $data['replace_speakers'] === true) {
                $activity->activitySpeakers()->delete();
            }

            if (!empty($data['custom_links']) && is_array($data['custom_links'])) {
                $this->storeCustomLinks($activity, $data['custom_links']);
            }

            if (!empty($data['speakers']) && is_array($data['speakers'])) {
                $this->attachSpeakers($activity, $data['speakers']);
            }

            return $activity->load([
                'type',
                'status',
                'registrationLinkMode',
                'registrationPage',
                'links.linkType',
                'activitySpeakers.speaker',
            ]);
        });
    }

    protected function createRegistrationPage(Activity $activity, array $data): ActivityRegistrationPage
    {
        $slug = $this->generateUniqueSlug($activity->title);

        return ActivityRegistrationPage::create([
            'activity_id' => $activity->id,
            'slug' => $slug,
            'access_token' => Str::random(40),
            'is_active' => true,
            'opens_at' => $data['registration_opens_at'] ?? null,
            'closes_at' => $data['registration_closes_at'] ?? null,
            'max_registrations' => $data['max_registrations'] ?? $activity->max_participants,
            'allow_public_registration' => $data['allow_public_registration'] ?? true,
        ]);
    }

    protected function createSystemRegistrationLink(Activity $activity, string $slug): void
    {
        $registrationLinkTypeId = $this->getRequiredLinkTypeId('Registration Link');

        $activity->links()->create([
            'link_type_id' => $registrationLinkTypeId,
            'title' => 'System Registration Link',
            'url' => url('/register/' . $slug),
            'is_system_generated' => true,
            'is_default' => true,
            'is_active' => true,
            'description' => 'Auto-generated registration link',
        ]);
    }

    protected function createCustomRegistrationLink(
        Activity $activity,
        string $url,
        ?string $title = null,
        bool $isDefault = false
    ): void {
        $registrationLinkTypeId = $this->getRequiredLinkTypeId('Registration Link');

        if ($isDefault) {
            $activity->links()->update(['is_default' => false]);
        }

        $activity->links()->create([
            'link_type_id' => $registrationLinkTypeId,
            'title' => $title ?: 'Registration Link',
            'url' => $url,
            'is_system_generated' => false,
            'is_default' => $isDefault,
            'is_active' => true,
            'description' => 'Custom provider registration link',
        ]);
    }

    protected function storeCustomLinks(Activity $activity, array $customLinks): void
    {
        foreach ($customLinks as $link) {
            if (empty($link['link_type_id']) || empty($link['url'])) {
                continue;
            }

            if (!empty($link['is_default'])) {
                $activity->links()->update(['is_default' => false]);
            }

            $activity->links()->create([
                'link_type_id' => $link['link_type_id'],
                'title' => $link['title'] ?? null,
                'url' => $link['url'],
                'is_system_generated' => false,
                'is_default' => $link['is_default'] ?? false,
                'is_active' => $link['is_active'] ?? true,
                'description' => $link['description'] ?? null,
            ]);
        }
    }

    protected function attachSpeakers(Activity $activity, array $speakers): void
    {
        foreach ($speakers as $speaker) {
            if (empty($speaker['speaker_id'])) {
                continue;
            }

            $activity->activitySpeakers()->updateOrCreate(
                [
                    'activity_id' => $activity->id,
                    'speaker_id' => $speaker['speaker_id'],
                ],
                [
                    'topic' => $speaker['topic'] ?? null,
                    'speaking_order' => $speaker['speaking_order'] ?? null,
                ]
            );
        }
    }

    protected function generateUniqueSlug(string $title): string
    {
        do {
            $slug = Str::slug($title) . '-' . Str::lower(Str::random(6));
        } while (ActivityRegistrationPage::where('slug', $slug)->exists());

        return $slug;
    }

    protected function getRequiredLinkTypeId(string $name): int
    {
        $id = LinkType::where('name', $name)->value('id');

        if (! $id) {
            throw new InvalidArgumentException("Required link type [{$name}] was not found.");
        }

        return (int) $id;
    }

    public function getRegistrationModeId(string $name): ?int
    {
        return RegistrationLinkMode::where('name', $name)->value('id');
    }
}
