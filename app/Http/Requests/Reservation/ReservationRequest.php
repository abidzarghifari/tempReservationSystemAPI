<?php

namespace App\Http\Requests\Reservation;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationRequest extends FormRequest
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
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'payment_methode' => ['nullable', 'integer', Rule::in([1,2,3,4,5])], // Contoh: 1=Tunai, 2=Kartu Kredit, 3=Transfer. Sesuaikan dengan sistem Anda.
            'total_payment' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['sometimes', 'boolean'], 
            'special_request' => ['nullable', 'string', 'max:500'],
            'checkin_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'checkout_date' => ['required', 'date', 'date_format:Y-m-d', 'after:checkin_date'],
        ];
    }
}
