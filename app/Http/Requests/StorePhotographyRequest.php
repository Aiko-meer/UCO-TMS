<?php

namespace App\Http\Requests;

/** Photography / video coverage request. */
class StorePhotographyRequest extends PublicRequestForm
{
    public function rules(): array
    {
        return [
            'email'       => ['required', 'email', 'max:255'],
            'f_name'      => ['required', 'string', 'max:100'],
            'l_name'      => ['required', 'string', 'max:100'],
            'middle'      => ['nullable', 'string', 'max:100'],
            'department'  => ['required', 'string', 'max:255'],
            'event'       => ['required', 'string', 'max:255'],
            'venue'       => ['required', 'string', 'max:255'],
            'start'       => ['required', 'string', 'max:20'],
            'end'         => ['required', 'string', 'max:20'],
            'purpose_doc' => ['required', 'string', 'max:2000'],
            'date_needed' => ['required', 'date'],
            'category'    => ['required', 'string', 'max:50'],
            'section'     => ['nullable', 'string', 'max:255'],
            'approve'     => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name', 'purpose_doc' => 'purpose'];
    }
}
