<?php

namespace App\Http\Requests;

/** UZ PR request. */
class StoreUzprRequest extends PublicRequestForm
{
    public function rules(): array
    {
        return [
            'full_name'           => ['required', 'string', 'max:200'],
            'email'               => ['required', 'email', 'max:255'],
            'department'          => ['required', 'string', 'max:255'],
            'date_needed'         => ['required', 'date'],
            'section'             => ['required', 'string', 'max:255'],
            'purpose'             => ['required', 'string', 'max:2000'],
            'date_event'          => ['required', 'date'],
            'content_information' => ['required', 'string', 'max:5000'],
            'content_attachment'  => ['required', 'url', 'max:2048'],
            'approve'             => ['required', 'string', 'max:255'],
            'sdg'                 => ['nullable', 'array'],
            'sdg.*'               => ['string', 'in:1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17'],
        ];
    }

    public function attributes(): array
    {
        return ['content_attachment' => 'content link', 'sdg.*' => 'SDG'];
    }
}
