<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->role, ['super_admin', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'request_token' => ['required', 'uuid'],
            'asset_id' => ['required', 'integer', 'exists:assets,id'],
            'from_location_id' => ['required', 'integer', 'exists:locations,id'],
            'to_location_id' => ['required', 'integer', 'different:from_location_id', 'exists:locations,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'reason' => ['required', 'string', 'max:2000'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'transfer_date' => ['required', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:15360'],
        ];
    }
}
