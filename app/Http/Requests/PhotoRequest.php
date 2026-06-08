<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048' // 2MB max
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título de la foto es obligatorio',
            'title.min' => 'El título debe tener al menos 3 caracteres',
            'image.required' => 'Debes seleccionar una imagen',
            'image.image' => 'El archivo debe ser una imagen',
            'image.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif',
            'image.max' => 'La imagen no puede pesar más de 2MB'
        ];
    }
}