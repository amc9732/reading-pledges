<?php

namespace App\Http\Requests\Domain;

use App\Models\Pledge;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PledgeRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pledge = $this->route('pledge');

        return [
            'student_id' => [
                'required',
                'integer',
                Rule::exists('students', 'id')->where('user_id', $this->user()?->id),
            ],
            'sponsor_id' => [
                'required',
                'integer',
                Rule::exists('sponsors', 'id')->where('user_id', $this->user()?->id),
                Rule::unique('pledges', 'sponsor_id')
                    ->where('student_id', $this->integer('student_id'))
                    ->ignore($pledge instanceof Pledge ? $pledge->id : null),
            ],
            'cents_per_minute' => ['required', 'integer', 'min:1', 'max:100000'],
            'max_cents' => ['nullable', 'integer', 'min:1', 'max:100000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sponsor_id.unique' => 'This sponsor already has a pledge for this student.',
        ];
    }
}
