<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required',
            'thumbnails.*' => 'image|mimes:jpeg,png,jpg,gif,webp',
            'category_ids' => 'required|array|min:1',
        ];

        if(!$this->has('old_video') || is_null($this->input('old_video'))) {
            $rules['video'] = 'required|mimes:'. config('media.videos.types') .'|max:'. config('media.videos.max_size');
        }

        if(!$this->has('all_thumbnail') || ($this->input('all_thumbnail') === '[]')) {
            $rules['thumbnails'] = 'required|array|min:1';
        }

        return $rules;
    }
}
