<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background-color: #c8f0f0;
            min-height: 100vh;
        }

        .container {
            padding: 20px;
        }

        .form-panel {
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .form-section {
            background: #c8f0f0;
            min-width: 280px;
        }

        .form-group {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .form-group label {
            min-width: 90px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            border: 1px solid #aaa;
            padding: 4px 8px;
            font-size: 14px;
            width: 160px;
            background: white;
        }

        .form-group input[readonly] {
            background: #c0c0c0;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        button {
            padding: 5px 20px;
            border: 1px solid #888;
            background: white;
            cursor: pointer;
            font-size: 14px;
            min-width: 80px;
        }

        button:hover {
            background: #e0e0e0;
        }

        .table-section {
            flex: 1;
            border: 1px solid #aaa;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            border: 1px solid #aaa;
            padding: 6px 12px;
            text-align: left;
            background: #f5f5f5;
            font-size: 14px;
        }

        table td {
            border: 1px solid #ddd;
            padding: 6px 12px;
            font-size: 13px;
            cursor: pointer;
        }

        table tr.selected td {
            background: #b8d8f8;
        }

        table tr:hover td {
            background: #e8f4f4;
        }

        .alert {
            padding: 8px 14px;
            margin: 10px 20px;
            border-radius: 3px;
            font-size: 13px;
        }

        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
        </div>
    @endif

    @yield('content')
</body>
</html>