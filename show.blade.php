@extends('layouts.app')

@section('content')
    <h1>Данные студента</h1>
    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>Имя:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>

    <a href="{{ route('students.index') }}">Назад к списку</a>
@endsection