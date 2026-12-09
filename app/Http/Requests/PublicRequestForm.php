<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for the request forms. Anyone may submit a form (visitors use the
 * public page), so authorize() is true; the rules decide what is accepted.
 *
 * Fields that only staff may set (status, who it is assigned to, who
 * approved it) are added by isStaff() and are IGNORED for public visitors,
 * so a visitor can't submit a request that is already "approved".
 */
abstract class PublicRequestForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function isStaff(): bool
    {
        return $this->user() !== null;
    }

    /** Trim text fields so "  Juan " and "Juan" are the same. */
    protected function prepareForValidation(): void
    {
        $clean = [];

        foreach ($this->except(['password']) as $key => $value) {
            if (is_string($value)) {
                $clean[$key] = trim($value);
            }
        }

        $this->merge($clean);
    }
}
