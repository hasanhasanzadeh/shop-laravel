<?php

namespace App\Http\ApiRequests\Customer;

use App\Helpers\ApiResponse;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateCustomerApiRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return User::rules([
            'national_code' => 'nullable|ir_national_id|unique:users,national_code,'.$this->id,
            'email' => 'nullable|email|unique:users,email,'.$this->id,
        ]);
    }

    protected function prepareForValidation(): void
    {
        $this->request->remove('mobile');
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::error(
                message: 'Validation errors',
                status: 422,
                errors: collect($validator->errors()->all())->values()->toArray()
            )
        );
    }
}
