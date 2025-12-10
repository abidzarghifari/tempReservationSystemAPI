<?php

namespace App\Http\Requests\RoomType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RoomTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //jika request berasal dari admin atau owner maka kembalikan true selainnya false.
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
            'name' => ['required', 'string', 'max:255', 'unique:rooms,name'],
            'price' => ['required', 'integer', 'min:0'],
            
            // Aturan untuk fasilitas (boolean dari checkbox)
            'ac' => ['sometimes', 'boolean'],
            'tv' => ['sometimes', 'boolean'],
            'wifi' => ['sometimes', 'boolean'],
            'heater' => ['sometimes', 'boolean'],
            'free_breakfast' => ['sometimes', 'boolean'],
            'free_laundry' => ['sometimes', 'boolean'],
            
            // Perhatikan typo 'deskription' sesuai dengan schema Anda
            'deskription' => ['required', 'string'],
            
            // Validasi untuk file upload gambar (bukan path-nya)
            'media' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
