<?php

namespace App\Support;

class PhoneNumberValidation
{
    public const PATTERN = '/^(?:\+[0-9]+|[0-9]+)$/';

    public static function rules(): array
    {
        return ['nullable', 'string', 'max:15', 'regex:' . self::PATTERN];
    }

    public static function messages(string $attribute = 'no_hp'): array
    {
        return [
            "{$attribute}.regex" => 'Nomor HP hanya boleh berisi angka. Tanda + hanya boleh di awal nomor (contoh: 08123456789, +628123456789).',
            "{$attribute}.max" => 'Nomor HP maksimal 15 karakter.',
        ];
    }
}
