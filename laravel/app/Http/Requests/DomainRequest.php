<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $url = $this->route('domain')?->id;

        return [
            'url' => $url ? 'nullable' : 'required|url|unique:domains,url',
        ];
    }
}
