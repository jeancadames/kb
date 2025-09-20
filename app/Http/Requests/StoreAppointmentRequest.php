<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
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
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],

            'appointment_at' => [
                'required',
                'date_format:Y-m-d H:i:s',

                function (string $attribute, $value, \Closure $fail) {
                    $tz = 'America/Santo_Domingo';
                    try {
                        $dtLocal = Carbon::createFromFormat('Y-m-d H:i:s', $value, $tz);
                    } catch (\Exception $e) {
                        return $fail('El formato de fecha y hora debe ser Y-m-d H:i:s.');
                    }
                    $nowLocal = now($tz);
                    if ($dtLocal->lessThanOrEqualTo($nowLocal)) {
                        return $fail('La cita debe ser en el futuro.');
                    }
                },
            ],
        ];
    }
}
