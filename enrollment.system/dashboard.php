<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
        }

        .btn {
            display: block;
            text-decoration: none;
            padding: 15px;
            margin: 15px 0;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        .students {
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
            color: white;
        }

        .students:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .logout {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: white;
        }

        .logout:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Dashboard</h2>

    <a href="students/index.php" class="btn students">
        📚 Students
    </a>

    <a href="logout.php" class="btn logout">
        🔓 Logout
    </a>
</div>

</body>
</html>