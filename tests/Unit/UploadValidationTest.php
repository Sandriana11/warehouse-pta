<?php
namespace Tests\Unit;

use App\Support\UploadValidation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UploadValidationTest extends TestCase
{
    public function test_photo_limits_and_format_are_enforced(): void
    {
        $this->assertTrue($this->valid('photo', $this->file('photo.jpg', "\xFF\xD8\xFF", 8 * 1024), UploadValidation::photo()));
        $validator = $this->validator('photo', $this->file('photo.jpg', "\xFF\xD8\xFF", 10 * 1024 + 1), UploadValidation::photo());
        $this->assertTrue($validator->fails());
        $this->assertSame('Foto item maksimal 10 MB.', $validator->errors()->first('photo'));
        $this->assertFalse($this->valid('photo', $this->file('photo.pdf', '%PDF-1.4', 100), UploadValidation::photo()));
    }

    public function test_reference_accepts_pdf_jpeg_and_png_up_to_fifteen_megabytes(): void
    {
        $this->assertTrue($this->valid('reference_file', $this->file('reference.pdf', '%PDF-1.4', 100), UploadValidation::referenceDocument()));
        $this->assertTrue($this->valid('reference_file', $this->file('reference.jpg', "\xFF\xD8\xFF", 100), UploadValidation::referenceDocument()));
        $this->assertTrue($this->valid('reference_file', $this->file('reference.jpeg', "\xFF\xD8\xFF", 100), UploadValidation::referenceDocument()));
        $this->assertTrue($this->valid('reference_file', $this->file('reference.png', "\x89PNG\r\n\x1a\n", 100), UploadValidation::referenceDocument()));
        $this->assertFalse($this->valid('reference_file', $this->file('reference.pdf', '%PDF-1.4', 15 * 1024 + 1), UploadValidation::referenceDocument()));
        $this->assertFalse($this->valid('reference_file', $this->file('payload.exe', 'MZ', 100), UploadValidation::referenceDocument()));
    }

    public function test_purchase_documents_use_different_pdf_and_image_limits(): void
    {
        $this->assertTrue($this->valid('po_file', $this->file('po.pdf', '%PDF-1.4', 20 * 1024), UploadValidation::purchaseDocument()));
        $this->assertFalse($this->valid('po_file', $this->file('po.pdf', '%PDF-1.4', 20 * 1024 + 1), UploadValidation::purchaseDocument()));
        $this->assertTrue($this->valid('do_file', $this->file('do.jpg', "\xFF\xD8\xFF", 10 * 1024), UploadValidation::purchaseDocument()));
        $this->assertFalse($this->valid('do_file', $this->file('do.jpg', "\xFF\xD8\xFF", 10 * 1024 + 1), UploadValidation::purchaseDocument()));
    }

    private function valid(string $field, UploadedFile $file, array $rules): bool
    {
        return !$this->validator($field, $file, $rules)->fails();
    }

    private function validator(string $field, UploadedFile $file, array $rules)
    {
        return Validator::make([$field => $file], [$field => $rules]);
    }

    private function file(string $name, string $header, int $kilobytes): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $header.str_repeat("\0", $kilobytes * 1024 - strlen($header)));
    }
}
