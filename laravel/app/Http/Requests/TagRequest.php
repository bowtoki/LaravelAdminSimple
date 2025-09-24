<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Tag;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'domain_id'  => 'required|exists:domains,id',
            'video_ids'  => 'nullable|array',
            'video_ids.*'=> 'exists:videos,id',
        ];
    }
}
