<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserUpdateRequest;

class UserController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('account_edit', compact('user'));
    }

    public function update(UserUpdateRequest $request)
    {
        $user = auth()->user();

        $validated = $request->validated();

        $user->update($validated);

        return redirect()->route('mypage')->with('success', 'アカウント情報を更新しました。');
    }
}