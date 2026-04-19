<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Logging out...</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 320px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 10px;
        }

        .loader {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4facfe;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 15px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        p {
            color: #555;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Logging Out</h2>
    <div class="loader"></div>
    <p>Please wait...</p>
</div>

</body>
</html>

<?php
session_destroy();

// delay para makita design
sleep(1);

header("Refresh:1; url=login.php");
exit();
?>