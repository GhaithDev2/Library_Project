<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {

            background-color: #F6F3EB;

            margin: 0;

        }

    </style>

</head>

<body>

    @include('partials.header')

    <div class="d-flex">

        @include('partials.sidebar')

        <main class="flex-grow-1 p-4">

            @yield('content')

        </main>

    </div>

</body>

</html>
