<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'code' => ['required', 'string', 'max:20', Rule::unique('tickets', 'code')->ignore($this->route('ticket'))],
            'price' => ['required', 'numeric', 'between:0,999999.99'],
            'status' => ['required', Rule::in(array_keys(Ticket::STATUS_LABELS))],
            'used_at' => ['nullable', 'date'],
        ];
    }
}
