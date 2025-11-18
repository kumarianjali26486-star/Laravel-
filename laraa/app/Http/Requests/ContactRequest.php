<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'name' =>  'required|string|max:255',
           'email' =>  'required|string|max:255',
           'subject' => 'required|string|max:255',
           'message' => 'required|string|min:10',
        ];
    }
    public function messages()
    {
        return [
            'message.min' => 'Please write at least 10 characters so we can understand your issue.',
        ];
    }
}
