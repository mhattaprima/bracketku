<?php

namespace App\Http\Requests\Tournament;

use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTournamentRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:1000'],
            'format' => ['nullable', Rule::enum(TournamentFormat::class)],
            'seeding_mode' => ['nullable', Rule::enum(SeedingMode::class)],
            'start_date' => ['nullable', 'date'],
        ];
    }
}
