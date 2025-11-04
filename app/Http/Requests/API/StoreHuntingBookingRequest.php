<?php

namespace App\Http\Requests\API;

use App\Enums\HttpStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;
use App\Models\HuntingBooking;

class StoreHuntingBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        return [
            'tour_name' => 'required|string|max:255',
            'hunter_name' => 'required|string|max:255',
            'guide_id' => 'required|exists:guides,id',
            'date' => 'required|date|after_or_equal:today',
            'participants_count' => 'required|integer|min:1|max:10',
        ];
    }

    /**
     * Configure the validator.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($this->guide_id && $this->date) {
                $exists = HuntingBooking::where('guide_id', $this->guide_id)
                    ->where('date', $this->date)
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('date', 'Этот гид уже забронирован на выбранную дату.');
                }
            }
        });
    }
}
