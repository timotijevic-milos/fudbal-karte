<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class GameUpdateRequest extends FormRequest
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
            'home_team' => ['required', 'string', 'max:100'],
            'away_team' => ['required', 'string', 'max:100'],
            'stadium' => ['required', 'string', 'max:100'],
            'starts_at' => ['required', 'date'],
        ];
    }
}
