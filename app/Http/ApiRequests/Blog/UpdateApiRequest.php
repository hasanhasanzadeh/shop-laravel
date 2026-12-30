<?php

namespace App\Http\ApiRequests\Blog;

use App\Helpers\ApiResponse;
use App\Models\Blog;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateApiRequest extends FormRequest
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
        return Blog::rules([
            'title' => 'sometimes|required|string|min:3|max:255',
            'slug' => 'sometimes|required|string|min:3|max:255|unique:blogs,slug',
            'description' => 'sometimes|required|string|min:3|max:100000',
            'status' => 'sometimes|required|boolean',
            'order' => 'sometimes|required|integer|min:0',
            'start_date' => 'sometimes|nullable|date',
            'photo'=>'sometimes|image|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:2048',
        ]);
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
