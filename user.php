<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 250px; padding: 8px; margin: 5px 0; }
        input[type="submit"] { padding: 9px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Register Here</h2>

    <form action="" method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" name="submit" value="Register">
    </form>

    <br><hr><br>

    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (isset($_POST['submit'])) {
        
        $servername = "127.0.0.1"; 
        $username = "root";       
        $password = "root"; // Aapka password 'root' yahan set kar diya hai
        $dbname = "user";         

        // Connection banana
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Connection check karna
        if ($conn->connect_error) {
            die("<p style='color: red; font-weight: bold;'>Database Connection Fail: " . $conn->connect_error . "</p>");
        }

        // Form se data lena
        $name = $_POST['name'];
        $email = $_POST['email'];
        $pass = $_POST['password']; 

        // Query: Aapke table ke naam `My data` ke liye backticks lagaye hain
        $sql = "INSERT INTO `My data` (`Name`, `Email`, `Password`) VALUES ('$name', '$email', '$pass')";

        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green; font-weight: bold; font-size: 18px;'>Success! Data database me save ho gaya hai. 👍</p>";
        } else {
            echo "<p style='color: red; font-weight: bold;'>MySQL Error: " . $conn->error . "</p>";
        }

        // Connection band karna
        $conn->close();
    }
    ?>

</body>
</html>
