<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? null;

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId,
            'avatar' => 'nullable|image|max:2048',
            'password' => $userId ? 'nullable|string|min:6' : 'required|string|min:6',
            'avatar_remove' => 'nullable|string',
        ];
    }
}
