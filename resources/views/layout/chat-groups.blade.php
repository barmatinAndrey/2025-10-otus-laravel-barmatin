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
            <form action="{{ route('chat-group.create') }}" method="post">
                @csrf
                <br>
                <input id="groupName" size="50" type="text" name="groupName" placeholder="Введите название новой группы" />
                <br>
                <br>
                <label for="users">Выберите пользователей:</label>
                <select id="users" name="users[]" multiple>
                    @foreach($chatUsers as $chatUser)
                        <option value="{{ $chatUser->id }}">{{ $chatUser->name }}</option>
                    @endforeach
                </select>
                <br>
                <br>
                <button class="btn btn-primary w-400 py-2"  type="submit" style="width: 400px">Сохранить</button>
            </form>
    </div>

@endsection
