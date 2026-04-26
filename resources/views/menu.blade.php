<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Management - Main Menu</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background-color: #c8f0f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .menu-box {
            text-align: center;
        }
        h1 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .menu-btn {
            display: block;
            width: 160px;
            margin: 8px auto;
            padding: 8px 0;
            border: 1px solid #888;
            background: white;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            color: black;
            text-align: center;
        }
        .menu-btn:hover { background: #e0e0e0; }
    </style>
</head>
<body>
    <div class="menu-box">
        <h1>Main Menu</h1>
        <a href="{{ route('guests.index') }}" class="menu-btn">Guest Management</a>
        <a href="{{ route('rooms.index') }}" class="menu-btn">Room Management</a>
        <a href="{{ route('reservations.index') }}" class="menu-btn">Reservation</a>
    </div>
</body>
</html>