<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Something Went Wrong</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* background: #fff7ed; */
            /* background-image: linear-gradient(to right, #ff416c, #ff4b2b); */
            background-image: linear-gradient(to right, #59c173, #a17fe0, #5d26c1);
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
            color: #ea580c;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>⚠️ Oops!</h1>
        <p>{{ $message ?? 'Something went wrong, please try again later.' }}</p>
        <a href="{{ url()->previous() }}">Go Back</a>
    </div>
</body>
</html>