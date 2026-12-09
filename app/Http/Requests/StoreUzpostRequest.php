<?php

namespace App\Http\Requests;

/** UZ Post request. */
class StoreUzpostRequest extends PublicRequestForm
{
    public function rules(): array
    {
        return [
            'email'      => ['required', 'email', 'max:255'],
            'f_name'     => ['required', 'string', 'max:100'],
            'l_name'     => ['required', 'string', 'max:100'],
            'middle'     => ['nullable', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:255'],
            'date_needed'        => ['required', 'date'],
            'section'            => ['required', 'string', 'max:255'],
            'purpose'            => ['required', 'string', 'max:2000'],
            'content_attachment' => ['required', 'url', 'max:2048'],
            'approve'            => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name', 'content_attachment' => 'content link'];
    }
}
