<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    @yield('head')
    @yield('head-bottom')
</head>

<body>
<style>
    .container {
        display: grid;
        place-items: center center;
        width: 400px;
    }
</style>
@yield('body')
</body>

</html>
