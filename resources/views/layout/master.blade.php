<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @include('layout.boorstrap')
</head>
<body>
    <div class="container">
        @include('layout.header')

        @yield('konten')
        @yield('list')

        @include('layout.footer')
    </div>

</body>
</html>
