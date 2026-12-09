<?php

namespace App\Http\Requests;

/** Trademark / logo use request. */
class StoreTrademarkRequest extends PublicRequestForm
{
    public function rules(): array
    {
        $rules = [
            'salutation'             => ['required', 'string', 'max:50'],
            'f_name'                 => ['required', 'string', 'max:255'],
            'middle_name'            => ['nullable', 'string', 'max:255'],
            'l_name'                 => ['required', 'string', 'max:255'],
            'category_requestor'     => ['required', 'string', 'max:255'],
            'position'               => ['required', 'string', 'max:255'],
            'department_org'         => ['required', 'string', 'max:255'],
            'contact_number'         => ['required', 'string', 'max:30'],
            'email'                  => ['required', 'email', 'max:255'],
            'office_address'         => ['required', 'string', 'max:500'],
            'trademark_to_use'       => ['required', 'string', 'max:255'],
            'date_to_use'            => ['required', 'date'],
            'category_trademark_use' => ['required', 'string', 'max:255'],
            'target_audience'        => ['required', 'string', 'max:500'],
            'materials_media'        => ['required', 'string', 'max:500'],
            'location_use'           => ['required', 'string', 'max:500'],
            'purpose_of_use'         => ['required', 'string', 'max:2000'],
            'note'                   => ['nullable', 'string', 'max:2000'],
        ];

        // Only staff entering a request for someone can record who approved it
        if ($this->isStaff()) {
            $rules['approved_by'] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name'];
    }
}
