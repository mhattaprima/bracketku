<?php

namespace App\Http\Requests\Match;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubmitMatchResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'score1' => ['required', 'integer', 'min:0', 'max:999'],
            'score2' => ['required', 'integer', 'min:0', 'max:999', 'different:score1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'score2.different' => 'Skor tidak boleh seri pada format eliminasi gugur.',
        ];
    }
}
