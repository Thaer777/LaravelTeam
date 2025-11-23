<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileToUserRequest extends FormRequest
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
        return [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'dateOfBirth' => 'required|date_format:d/m/Y',
            'personalPhoto' => 'required|image|max:2048|mimes:png,jpg,jpeg,gif',
            'IDPhoto' => 'required|image|max:2048|mimes:png,jpg,jpeg,gif'
            ];}
        public function messages()
        {
            return [
                'firstName.required' => 'First name is required.',
                'firstName.string' => 'First name must be a string.',
                'firstName.max' => 'First name may not be greater than 255 characters.',
                'lastName.required' => 'Last name is required.',
                'lastName.string' => 'Last name must be a string.',
                'lastName.max' => 'Last name may not be greater than 255 characters.',
                'dateOfBirth.required' => 'Date of birth is required.',
                'personalPhoto.required' => 'Personal photo is required.',
                'personalPhoto.image' => 'Personal photo must be an image file.',
                'IDPhoto.required' => 'ID photo is required.',
                'IDPhoto.image' => 'ID photo must be an image file.',
            ];
        }
    }

