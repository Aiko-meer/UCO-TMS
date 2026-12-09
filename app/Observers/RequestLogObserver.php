<?php

namespace App\Observers;

use App\Models\Photo_vid_request_informations;
use App\Models\Publishing_request_informaitons;
use App\Models\RequestLog;
use App\Models\Socmed_request_information;
use App\Models\Soft_copy_requests;
use App\Models\TrademarkRequest;
use Illuminate\Database\Eloquent\Model;

/**
 * Watches the five request tables. Whatever code changes a request (a
 * controller today, something else tomorrow), the history entry is written
 * here, so no status change can slip through without a request_logs row.
 */
class RequestLogObserver
{
    public function created(Model $model): void
    {
        RequestLog::record($this->formOf($model), $model->request_id, 'submitted', null, $model->status ?? 0);
    }

    public function updated(Model $model): void
    {
        $form = $this->formOf($model);

        if ($model->wasChanged('status')) {
            RequestLog::record($form, $model->request_id, 'status_changed', $model->getOriginal('status'), $model->status);
        }

        // For social media requests "produce" is the poster's name, not an assignment
        if ($model->wasChanged('produce') && ! $model instanceof Socmed_request_information) {
            $assignee = $model->produce;

            RequestLog::record(
                $form,
                $model->request_id,
                filled($assignee) ? 'assigned' : 'unassigned',
                null,
                null,
                filled($assignee) ? (string) $assignee : null,
            );
        }
    }

    private function formOf(Model $model): string
    {
        return match (true) {
            $model instanceof Socmed_request_information       => 'socmed',
            $model instanceof Publishing_request_informaitons  => $model->specification ?: 'creative',
            $model instanceof Photo_vid_request_informations   => 'photography',
            $model instanceof Soft_copy_requests               => 'softcopy',
            $model instanceof TrademarkRequest                 => 'trademark',
            default                                            => 'unknown',
        };
    }
}
