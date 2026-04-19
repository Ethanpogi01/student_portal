<?php include '../db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            margin-bottom: 20px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .add-btn {
            background: linear-gradient(135deg, #36d1dc, #5b86e5);
        }

        .search-box input {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .search-box button {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #4facfe;
            color: white;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
        }

        table th {
            background: #4facfe;
            color: white;
        }

        table tr:nth-child(even) {
            background: #f2f2f2;
        }

        table tr:hover {
            background: #e6f2ff;
        }

        .delete-btn {
            color: white;
            background: #ff4d4d;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #cc0000;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top-bar">
        <h2>Students</h2>
        <a href="add.php" class="btn add-btn">+ Add Student</a>
    </div>

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button>Search</button>
    </form>

    <br>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        <?php
        $q = isset($_GET['search']) ? $_GET['search'] : '';
        $res = $conn->query("SELECT * FROM students WHERE fullname LIKE '%$q%'");

        while($r = $res->fetch_assoc()){
            echo "<tr>
                <td>{$r['fullname']}</td>
                <td>{$r['email']}</td>
                <td>
                    <a class='delete-btn' href='delete.php?id={$r['student_id']}' 
                       onclick=\"return confirm('Are you sure?')\">
                       Delete
                    </a>
                </td>
            </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>