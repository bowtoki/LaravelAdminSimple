<?php

namespace App\Http\Requests\Auth;

use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Cho phép tất cả truy cập, bạn có thể tùy chỉnh nếu cần
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'toc' => ['accepted'], // để validate checkbox phải được check
        ];
    }

    /**
     * Tùy chỉnh thông báo lỗi (nếu muốn)
     */
    public function messages(): array
    {
        return [
            'token.required' => 'Mã token reset mật khẩu là bắt buộc.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'toc.accepted' => 'Bạn phải đồng ý với các điều khoản và điều kiện.',
        ];
    }
}
