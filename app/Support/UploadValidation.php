<?php
namespace App\Support;

use Illuminate\Http\UploadedFile;

class UploadValidation
{
    public static function photo(): array
    {
        return ['nullable', 'file', function (string $attribute, mixed $value, \Closure $fail) {
            if (!$value instanceof UploadedFile || !$value->isValid()) return;
            if (!in_array($value->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $fail('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            } elseif ($value->getSize() > 10 * 1024 * 1024) {
                $fail('Foto item maksimal 10 MB.');
            }
        }];
    }

    public static function referenceDocument(): array
    {
        return ['nullable', 'file', function (string $attribute, mixed $value, \Closure $fail) {
            if (!$value instanceof UploadedFile || !$value->isValid()) return;
            if (!in_array($value->getMimeType(), ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'], true)) {
                $fail('Format reference harus PDF, JPG, JPEG, atau PNG.');
            } elseif ($value->getSize() > 15 * 1024 * 1024) {
                $fail('Reference document maksimal 15 MB.');
            }
        }];
    }

    public static function purchaseDocument(): array
    {
        return ['nullable', 'file', function (string $attribute, mixed $value, \Closure $fail) {
            if (!$value instanceof UploadedFile || !$value->isValid()) return;
            $mime = $value->getMimeType();
            if ($mime === 'application/pdf') {
                if ($value->getSize() > 20 * 1024 * 1024) $fail('File PO/DO PDF maksimal 20 MB.');
                return;
            }
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $fail('Format PO/DO harus PDF, JPG, JPEG, PNG, atau WEBP.');
            } elseif ($value->getSize() > 10 * 1024 * 1024) {
                $fail('Gambar PO/DO maksimal 10 MB.');
            }
        }];
    }
}
