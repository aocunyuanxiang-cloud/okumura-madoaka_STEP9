<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'name_kanji' => ['required', 'regex:/^[\p{Han}々〆〇]+$/u', 'max:255'],
            'name_kana' => ['required', 'regex:/^[ァ-ヶー]+$/u', 'max:255'],
            'email' => ['required', 'string', 'email', 'regex:/^[\x21-\x7E]+$/', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'ユーザー名を入力してください。',
            'name.max' => 'ユーザー名は255文字以内で入力してください。',

            'name_kanji.required' => '名前（漢字）を入力してください。',
            'name_kanji.regex' => '名前（漢字）は漢字のみで入力してください。',
            'name_kanji.max' => '名前（漢字）は255文字以内で入力してください。',

            'name_kana.required' => '名前（カナ）を入力してください。',
            'name_kana.regex' => '名前（カナ）は全角カタカナで入力してください。',
            'name_kana.max' => '名前（カナ）は255文字以内で入力してください。',

            'email.required' => 'Eメールを入力してください。',
            'email.email' => '正しいEメール形式で入力してください。',
            'email.regex' => 'Eメールは半角文字で入力してください。',
            'email.unique' => 'このEメールはすでに登録されています。',

            'password.required' => 'パスワードを入力してください。',
            'password.confirmed' => '確認用パスワードが一致しません。',
        ];
    }
}