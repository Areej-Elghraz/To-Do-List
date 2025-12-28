<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'To-Do List')</title>
    <!-- Css File -->
    <link rel="stylesheet" href="./css/style.css">
    {{-- <link rel="stylesheet" href="./css/bootstrap.min.css"> --}}
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    {{-- <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/> --}}
    <!-- Page Icon -->
    <link rel="icon" href="@yield('page_icon', './img/sticky-note.png')">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>
<body>
    @session('error')
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endsession
    @session('success')
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endsession
    @yield('body')
    <script src="./script/script.js"></script>
    {{-- <script src="./script/bootstrap.bundle.min.js"></script> --}}
</body>
</html>