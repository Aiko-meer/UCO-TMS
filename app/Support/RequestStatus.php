<?php

namespace App\Support;

/**
 * One place for status codes: code => [label, colour].
 * Used by the public tracking page and by the request history.
 */
class RequestStatus
{
    public const SOCMED = [
        0 => ['Pending', 'warning'],
        1 => ['Approved', 'success'],
        2 => ['Posted', 'success'],
        3 => ['Rejected', 'danger'],
    ];

    public const PUBLISHING = [
        0 => ['Pending', 'warning'],
        1 => ['Approved', 'success'],
        2 => ['In progress', 'info'],
        3 => ['Rejected', 'danger'],
        4 => ['For approval', 'primary'],
    ];

    public const PHOTO = [
        0 => ['Pending', 'warning'],
        1 => ['Approved', 'success'],
        2 => ['Done', 'success'],
        3 => ['Rejected', 'danger'],
    ];

    public const RELEASE = [
        0 => ['Pending', 'warning'],
        1 => ['Done', 'success'],
        2 => ['Rejected', 'danger'],
    ];

    private const FORM_LABELS = [
        'socmed'      => 'Social Media Request',
        'photography' => 'Photography / Video Request',
        'video'       => 'Photography / Video Request',
        'layout'      => 'Layout Request',
        'production'  => 'Production Request',
        'uzpost'      => 'UZ Post Request',
        'uzpr'        => 'UZ PR Request',
        'softcopy'    => 'Soft Copy Request',
        'trademark'   => 'Trademark Request',
    ];

    public static function mapFor(string $form): array
    {
        return match ($form) {
            'socmed'               => self::SOCMED,
            'photography', 'video' => self::PHOTO,
            'softcopy', 'trademark' => self::RELEASE,
            default                => self::PUBLISHING,
        };
    }

    public static function label(string $form, mixed $code): string
    {
        $code = $code === null || $code === '' ? 0 : (int) $code;

        return self::mapFor($form)[$code][0] ?? 'Unknown';
    }

    public static function formLabel(string $form): string
    {
        return self::FORM_LABELS[$form] ?? 'Creative Request';
    }
}
