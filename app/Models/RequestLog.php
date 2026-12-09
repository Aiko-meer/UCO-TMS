<?php

namespace App\Models;

use App\Support\RequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class RequestLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'request_id', 'form', 'event', 'from_status', 'to_status', 'assigned_to', 'actor_id', 'created_at',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Write one history entry. The actor is whoever is logged in (null for a
     * public requester). Skipped quietly if the table is not migrated yet.
     */
    public static function record(
        string $form,
        ?string $requestId,
        string $event,
        mixed $from = null,
        mixed $to = null,
        ?string $assignedTo = null,
    ): ?self {
        if (blank($requestId) || ! Schema::hasTable('request_logs')) {
            return null;
        }

        return static::create([
            'request_id'  => $requestId,
            'form'        => $form,
            'event'       => $event,
            'from_status' => $from === null ? null : (string) $from,
            'to_status'   => $to === null ? null : (string) $to,
            'assigned_to' => $assignedTo,
            'actor_id'    => auth()->id(),
            'created_at'  => now(),
        ]);
    }

    /** One plain sentence, safe to show to the requester (no staff names). */
    public function describe(): string
    {
        $form = RequestStatus::formLabel($this->form);

        return match ($this->event) {
            'submitted'      => "{$form} submitted",
            'status_changed' => "{$form}: status changed to ".RequestStatus::label($this->form, $this->to_status),
            'assigned'       => "{$form}: assigned to a team member",
            'unassigned'     => "{$form}: unassigned",
            'deleted'        => "{$form} removed",
            default          => $form,
        };
    }

    /** What the public tracking page shows: oldest first, no deletions, no names. */
    public static function publicTimeline(?string $requestId): array
    {
        if (blank($requestId) || ! Schema::hasTable('request_logs')) {
            return [];
        }

        return static::where('request_id', $requestId)
            ->where('event', '!=', 'deleted')
            ->orderBy('created_at')->orderBy('id')
            ->get()
            ->map(fn (self $log) => [
                'text' => $log->describe(),
                'at'   => $log->created_at?->toIso8601String(),
            ])
            ->all();
    }
}
