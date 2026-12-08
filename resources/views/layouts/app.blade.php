
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | SportaSpace</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f4f7fb;
            color: #183044;
        }

        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #102f43;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e99039;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 28px;
            box-shadow: 0 3px 12px #00000008;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #00000008;
            margin-top: 20px;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718096;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e5eaf0;
            text-align: left;
        }

        th {
            background: #f4f7fb;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #e99039;
            color: white;
        }

        .btn-edit {
            background: #249b67;
            color: white;
        }

        .btn-delete {
            background: #dc5555;
            color: white;
        }

        .btn-cancel {
            background: #718096;
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ea;
            border-radius: 7px;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #d8f5e5;
            color: #187044;
        }

        .error {
            background: #ffe1e1;
            color: #a52a2a;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    @include('partials.sidebar')

    <main class="main">

        <div class="topbar">
            <strong>SportaSpace Admin</strong>
            <span style="float:right">Laravel Dashboard</span>
        </div>

        @yield('content')

    </main>

</body>
</html>
