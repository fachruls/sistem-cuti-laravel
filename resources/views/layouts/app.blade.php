<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Cuti PA Sendawar')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        header {
            background: #1b5e20;
            color: white;
            padding: 12px 16px;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        nav {
            width: 220px;
            background: #2e7d32;
            color: white;
        }
        nav a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
        }
        nav a:hover {
            background: #1b5e20;
        }
        main {
            flex: 1;
            padding: 16px;
            background: white;
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            nav {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<header>
    <strong>Sistem Cuti PA Sendawar</strong>
</header>

<div class="container">
    @include('layouts.sidebar')

    <main>
        @yield('content')
    </main>
</div>

</body>
</html>
