<?php

namespace App\Notifications;

use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Notifications\Notification;

class LetterWorkflowNotification extends Notification
{
    public const EVENT_SUBMITTED = 'letter_submitted';

    public const EVENT_RESUBMITTED = 'letter_resubmitted';

    public const EVENT_REVISION_NEEDED = 'revision_needed';

    public const EVENT_STATUS_UPDATED = 'status_updated';

    public const EVENT_SENT_TO_AGENCY = 'sent_to_agency';

    public const EVENT_RECEIPT_CONFIRMED = 'receipt_confirmed';

    public const EVENT_AGENCY_RESPONDED = 'agency_responded';

    public const EVENT_ARCHIVED = 'letter_archived';

    public function __construct(
        public readonly string $event,
        public readonly string $title,
        public readonly string $message,
        public readonly LetterRequest $letterRequest,
        public readonly User $actor,
        public readonly string $url,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification stored in the database.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'title' => $this->title,
            'message' => $this->message,
            'letter_request_id' => $this->letterRequest->id,
            'letter_number' => $this->letterRequest->letter_number,
            'letter_type' => $this->letterRequest->letterType?->name,
            'actor_name' => $this->actor->name,
            'url' => $this->url,
        ];
    }
}
