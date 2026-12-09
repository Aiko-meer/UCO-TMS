<?php

namespace App\Http\Requests;

/** Production (tarpaulins, banners, printed materials) request. */
class StoreProductionRequest extends PublicRequestForm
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
            'category'           => ['required', 'string', 'max:100'],
            'other_category'     => ['nullable', 'string', 'max:255'],
            'purpose'            => ['required', 'string', 'max:2000'],
            'content_info'       => ['nullable', 'string', 'max:5000'],
            'content_attachment' => ['nullable', 'url', 'max:2048'],
            'approve'            => ['required', 'string', 'max:255'],
            'category_sod'       => ['nullable', 'string', 'max:100'],
            'date_needed_socmed' => ['nullable', 'date'],
            'size'               => ['required', 'string', 'max:255'],
            'quantity'           => ['nullable', 'integer', 'min:1', 'max:100000'],
            'type_material'      => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name', 'content_attachment' => 'content link'];
    }
}
