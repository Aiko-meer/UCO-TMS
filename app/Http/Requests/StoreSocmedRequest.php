<?php

namespace App\Http\Requests;

/** Social media post / coverage request (public form and staff "new request"). */
class StoreSocmedRequest extends PublicRequestForm
{
    public function rules(): array
    {
        $rules = [
            'email'      => ['required', 'email', 'max:255'],
            'f_name'     => ['required', 'string', 'max:100'],
            'l_name'     => ['required', 'string', 'max:100'],
            'middle'     => ['nullable', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:255'],
            'purpose'             => ['required', 'string', 'max:2000'],
            'date_needed'         => ['required', 'date'],
            'category'            => ['required', 'string', 'max:255'],
            'category_layout'     => ['nullable', 'string', 'max:100'],
            'specification'       => ['required', 'string', 'max:100'],
            'content_information' => ['nullable', 'string', 'max:5000'],
            'section'             => ['nullable', 'string', 'max:255'],
            'approve'             => ['nullable', 'string', 'max:255'],
            'content_attachement' => ['nullable', 'url', 'max:2048'],
            'needs_layout'        => ['nullable', 'string'],
            'reference.*'         => ['nullable', 'file', 'mimes:pdf,docx,jpg,png', 'max:10240'],
            'album_photo.*'       => ['nullable', 'file', 'mimes:pdf,docx,jpeg,jpg,png', 'max:20480'],
        ];

        if ($this->isStaff()) {
            $rules += [
                'produce'   => ['nullable', 'string', 'max:255'],
                'published' => ['nullable', 'string', 'max:255'],
                'status'    => ['nullable', 'string', 'max:10'],
            ];
        }

        return $rules;
    }

    /**
     * The public form posts Category as checkboxes (category[]). Staff forms
     * still post a single value. Both are stored as one comma-separated
     * string so existing views, exports and notifications keep working.
     */
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $category = $this->input('category');

        if (is_array($category)) {
            $selected = array_values(array_unique(array_filter(array_map(
                fn ($value) => is_string($value) ? trim($value) : $value,
                $category
            ), fn ($value) => $value !== null && $value !== '')));

            $this->merge(['category' => implode(', ', $selected)]);
        }
    }

    public function attributes(): array
    {
        return ['f_name' => 'first name', 'l_name' => 'last name', 'content_attachement' => 'content link'];
    }
}
