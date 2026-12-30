<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'quantity' => ['required', 'integer', 'min:1'],
            'sale_start' => ['required', 'date'],
            'sale_end' => ['required', 'date', 'after:sale_start'],
        ];
    }
}