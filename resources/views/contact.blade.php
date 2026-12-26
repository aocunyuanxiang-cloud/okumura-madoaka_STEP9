@extends('layouts.app')

@section('title', 'お問い合わせ')

@section('content')

<h1 class="contact-title">お問い合わせ</h1>

<form action="{{ route('contact.submit') }}" method="POST">
    @csrf

    <div class="contact-form-group">
        <label for="name" class="form-label">名前</label>
        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="contact-form-group">
        <label for="email" class="form-label">メールアドレス</label>
        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>

    <div class="contact-form-group">
        <label for="message" class="form-label">お問い合わせ内容</label>
        <textarea id="message" name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
    </div>

    <div class="contact-buttons">
        <a href="{{ route('index') }}" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">送信</button>
    </div>
</form>

@endsection