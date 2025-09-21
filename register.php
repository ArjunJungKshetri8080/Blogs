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
            $sql = "INSERT INTO users (username, firstname, lastname) VALUES ('$name', '$firstname', '$lastname')";
            $result = $conn->query($sql);

            if ($result === TRUE) {
                $_SESSION['name'] = $name;
                $_SESSION['firstname'] = $firstname;
                $_SESSION['lastname'] = $lastname;
                header('location: ./login.php');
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
    .mb-3 {
        margin: 20px;
    }
    .mb-3 p {
        color: red;
    }
</style>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST">
        <div class="mb-3">
            <input  type="text" placeholder="Name" name="name">
            <p><?php echo $errorname ?></p>
        </div>
        
        <div class="mb-3">
            <input  type="text" placeholder="Enter your First name" name="firstname">
            <p><?php echo  $errorfirst ?></p>
        </div>
        <div class="mb-3">
            <input  type="text" placeholder="Enter your Last name" name="lastname">
            <p><?php echo $errorlast ?></p>
        </div>
        <div class="mb-3">
            <button  type="submit">Signup</button>
        </div>
    </form>
</body>

