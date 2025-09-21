

<?php 

    session_start();
    include './dbconnection.php';
    $errorname = $errorfirst = $errorlast = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        
        if ($name == '') {
            $errorname = 'Fill the name';
        }
        if ($firstname == '') {
            $errorfirst = 'Fill the name';
        }
        if ($lastname == '') {
            $errorlast = 'Fill the name';
        }
        if (!$name == '' && !$firstname == '' && !$lastname == '') {
            $sql = "SELECT * FROM users WHERE firstname='$firstname' and lastname='$lastname'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();


            if (isset($row)) {
                $_SESSION['name'] = $row['name'];
                $_SESSION['firstname'] = $row['firstname'];
                $_SESSION['lastname'] = $row['lastname'];
                header('location: ./dashboard.php');
            }
        } else {
            echo 'Something went wrong.';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>
    * {
        margin: 0;
        padding: 0;
    }
    .mb-3 {
        margin: 30px;
    }
</style>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST">
        <div class="mb-3">
            <label for="">Name</label>
            <input type="text" placeholder="Enter your Name..." name="name">
        </div>
        <div class="mb-3">
            <label for="">First Name</label>
            <input type="text" placeholder="Enter your First name..." name="firstname">
        </div>
        <div class="mb-3">
            <label for="">Last Name</label>
            <input type="text" placeholder="Enter your Last name..." name="lastname">
        </div>
        <div class="mb-3">
            <button type="submit">Login</button>
        </div>
    </form>
</body>
</html>

