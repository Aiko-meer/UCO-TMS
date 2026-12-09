<?php

namespace App\Http\Requests;

/** Soft copy (yearbook photo) request. */
class StoreSoftcopyRequest extends PublicRequestForm
{
    public function rules(): array
    {
        return [
            'f_name'        => ['required', 'string', 'max:255'],
            'middle_name'   => ['nullable', 'string', 'max:255'],
            'l_name'        => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'regex:/@uz\.edu\.ph$/'],
            'number'        => ['required', 'string', 'max:20'],
            'is_graduating' => ['required', 'in:Yes,No'],
            'school_level'  => ['required', 'string', 'max:100'],
            'program'       => ['required', 'string', 'max:255'],
            'year_level'    => ['required', 'string', 'max:50'],
            'grad'          => ['nullable', 'string', 'max:10'],
            'date_photo'    => ['required', 'date'],
            'id_number'     => ['required', 'string', 'max:50'],
            'id_attachment' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return ['email.regex' => 'Please use your UZ email address (ending in @uz.edu.ph).'];
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name', 'id_attachment' => 'ID photo'];
    }
}
