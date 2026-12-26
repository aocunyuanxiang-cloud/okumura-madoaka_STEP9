@extends('layouts.app')
@section('title', 'アカウント情報編集')
@section('content')

<h1 class="account-edit-title">アカウント情報編集</h1>

<form action="{{ route('account.update') }}" method="POST">
    @csrf
    @method('put')

    <div class="account-edit-form-group">
        <label for="name" class="form-label">ユーザ名</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
    </div>

    <div class="account-edit-form-group">
        <label for="email" class="form-label">Eメール</label>
        <input type="text" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
    </div>

    <div class="account-edit-form-group">
        <label for="name_kanji" class="form-label">名前</label>
        <input type="text" id="name_kanji" name="name_kanji" class="form-control" value="{{ old('name_kanji', $user->name_kanji) }}" required>
    </div>

    <div class="account-edit-form-group">
        <label for="name_kana" class="form-label">カナ</label>
        <input type="text" id="name_kana" name="name_kana" class="form-control" value="{{ old('name_kana', $user->name_kana) }}" required>
    </div>

    <div class="account-edit-buttons">
        <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>

        <button type="submit" class="btn btn-primary">更新</button>
    </div>
</form>

@endsection