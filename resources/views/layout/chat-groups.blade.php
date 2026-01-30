@extends('layout.root')

@section('title', 'Список групповых чатов')

@section('head')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
@endsection

@section('body')
    <div class="px-4 py-5 my-5 text-center">
        @foreach($chatGroups as $chatGroup)
            <h1 class="h3 mb-3 fw-normal">{{ $chatGroup->name }}</h1>
        @endforeach
    </div>

@endsection
