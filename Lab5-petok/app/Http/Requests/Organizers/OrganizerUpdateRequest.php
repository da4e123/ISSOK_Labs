<?php

namespace App\Http\Requests\Organizers;

use Illuminate\Foundation\Http\FormRequest;

class OrganizerUpdateRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('organizer')->id; // ID from the route

        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:organizers,email,' . $id,
            'phone' => 'required|string|max:20|unique:organizers,phone,' . $id,
        ];
    }
}
