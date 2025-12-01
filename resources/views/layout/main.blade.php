@extends('layout.root')

@section('title', 'Главная страница')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@endsection

@section('body')
    <div class="px-4 py-5 my-5 text-center">
        <h1 class="display-5 fw-bold text-body-emphasis">Тут будет контент</h1>
        <br>
        <a href="{{ route('personal-account') }}" class="btn btn-primary w-400 py-2"  type="submit" style="width: 400px">Личный кабинет</a>
    </div>
@endsection
