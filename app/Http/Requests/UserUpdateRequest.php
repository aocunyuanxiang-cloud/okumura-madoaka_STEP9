<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = auth()->user();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'name_kanji' => ['required', 'regex:/^[\p{Han}々〆〇]+$/u', 'max:255'],
            'name_kana' => ['required', 'regex:/^[ァ-ヶー　]+$/u', 'max:255'],
        ];
    }
}