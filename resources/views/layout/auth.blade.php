@extends('layout.root')

@section('title', 'Аутентификация')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@endsection

@section('body')
    <div class="container">
        <h1 class="h3 mb-3 fw-normal">Вход в систему</h1>
        <div class="form-floating" style="width: 400px"> <input type="text" class="form-control" id="floatingInput"> <label for="floatingInput">Логин</label> </div>
        <br>
        <div class="form-floating" style="width: 400px"> <input type="password" class="form-control" id="floatingPassword"> <label for="floatingPassword">Пароль</label> </div>
        <br>
        <a href="{{ route('main') }}" class="btn btn-primary w-400 py-2" type="submit" style="width: 400px">Войти</a>
        <br>
        <br>
        <a href="{{ route('registration') }}" class="btn btn-primary w-400 py-2" type="submit" style="width: 400px">Регистрация</a>
    </div>
@endsection
