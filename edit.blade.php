@extends('layouts.app')

@section('content')
    <h1>Редактировать студента: {{ $student->name }}</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT') {{-- Обязательно для метода PUT --}}
        
        <div>
            <label>Имя:</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}" required>
        </div>
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        </div>
        <div>
            <label>Новый пароль (оставьте пустым, если не меняете):</label>
            <input type="password" name="password">
        </div>
        <button type="submit">Обновить</button>
    </form>

    <a href="{{ route('students.index') }}">Назад к списку</a>
@endsection