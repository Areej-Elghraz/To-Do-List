<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(to right, #6441a5, #2a0845);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>🚫 Access Denied</h1>
        <p>You don’t have permission to access this page.</p>
        <a href="{{ url()->previous() }}">Go Back</a>
    </div>
</body>
</html>