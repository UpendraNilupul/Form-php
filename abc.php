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

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);
    $rollno = mysqli_real_escape_string($conn,$_POST['rollno']);
    $email = mysqli_real_escape_string($conn, $_POST['emailid']);
    $department = mysqli_real_escape_string($conn, $_POST['derpartment']);

    $sql = "INSERT INTO student(year,name,rollno,email,department) Values('$year','$name','$rollno','$email','$department')";
    
    if (mysqli_query($conn, $sql) == TRUE) {
        echo "<script>alert('Details added'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $sql2 ."<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);

?>