<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'sector_id' => ['required', 'integer', 'exists:sectors,id'],
            'code' => ['required', 'string', 'max:20', 'unique:tickets,code'],
            'price' => ['required', 'numeric', 'between:-999999.99,999999.99'],
            'status' => ['required', 'string', 'max:20'],
            'used_at' => ['nullable'],
        ];
    }
}
