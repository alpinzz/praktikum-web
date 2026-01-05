<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrganizationMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->user()->isAdmin()) {
            return true;
        }

        return $this->input('division_id') == $this->user()->division_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'division_id' => ['required', 'exists:divisions, id'],
            'name' => ['require', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'photo' => ['image', 'nullable', 'max:2048'],
            'order' => ['integer', 'min:0']
        ];
    }
}
