<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Not Found</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: linear-gradient(to right, #2980b9, #2c3e50);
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
            color: #3490dc;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>😢 Page Not Found</h1>
        <p>The page you are looking for does not exist.</p>
        <a href="{{ url('/') }}">Go to Home</a>
    </div>
</body>
</html>