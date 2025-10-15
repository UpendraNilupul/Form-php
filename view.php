<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project management system</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <center>
        <h1>ABC University</h1>
        <h2>Project management system</h2>    
    </center>

<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "tutedb";

    //Create connection
    $conn = mysqli_connect($servername, $username, $password,$database);

    //check connection
    if (!$conn) {
        die("Connection failed: " .mysqli_connect_error());
    }

    $sql = "SELECT * FROM student";
    $result = mysqli_query($conn, $sql);

    echo "<table id='records'>";
    echo "<tr>";
        echo "<th>Academic Year</th>";
        echo "<th>Name</th>";
        echo "<th>ROll No</th>";
        echo "<th>email</th>";
        echo "<th>Department</th>";
    echo "</tr>";

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>",$row['year'],
                "</td><td>",$row['name'],
                "</td><td>",$row['rollNo'],
                "</td><td>",$row['email'],
                "</td><td>",$row['department'],
                "</td></tr>";

        }
        echo "</table>";
    }else {
        echo "empty table";
    }

    mysqli_close($conn);
?>
    
</body>
</html>