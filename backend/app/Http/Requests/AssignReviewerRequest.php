<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignReviewerRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Add editor authentication/authorization for a production application.
        return true;
    }

    public function rules(): array
    {
        return [
            'articleId' => ['required', 'string', 'max:100'],
            'reviewerId' => ['required', 'string', 'max:100'],
        ];
    }
}
