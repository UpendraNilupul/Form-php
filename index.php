<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css" >
    <script src="ckeditor/ckeditor.js"></script>
    <title>Form</title>
</head>
<body>
    <center>
        <h1>ABC University</h1>
        <h2>Project management system</h2> 
        
        <button class="buttonupdate" onclick="window.location.href='view.php'">View project</button>
    </center>
    
    <div class="container"></div>
    <form action="abc.php" method="POST">
        <label for="year">Year</label>
        <input type="text" name="year" placeholder="Year" required>

        <label for="name">Student full name</label>
        <input type="text" name="name" placeholder="Name" required>

        <label for="iit">Student IIT No</label>
        <input type="text" name="rollno" placeholder="Roll No" required>

        <label for="email">Student Email</label>
        <input type="text" name="emailid" placeholder="EmailId" required>

        <label for="department">Student Deparment</label>
        <select name="department" id="">
            <option value="">Select the deparment</option>
            <option value="CS">CS</option>
            <option value="SE">SE</option>
            <br>
        </select>
        <input type="submit" value="submit">
    </form>
    
</body>
</html>