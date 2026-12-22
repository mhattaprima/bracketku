<?php

namespace App\Http\Requests\Bracket;

use App\Enums\SeedingMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateBracketRequest extends FormRequest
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
            'seeding_mode' => ['nullable', Rule::enum(SeedingMode::class)],
        ];
    }
}
