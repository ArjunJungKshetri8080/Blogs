<?php 
    session_start();
    if (isset($_SESSION["name"])) {
        header('location: ../login.php');
    }
    include '../dbconnection.php';
    
    $title = $description = $author = $date = '';
    $errorTitle = $errorDes = $errorAuthor = $errorDate = '';
    
    
    $editId = $_GET['id'];
    $sql = "SELECT * FROM blogs WHERE id = '$editId'";
    $result = $conn->query($sql);
    

    if ($result) {
        $row = $result->fetch_assoc();

        $title = $row["title"];
        $description = $row["description"];
        $author = $row["author"];
        $date = $row["date"];
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = htmlspecialchars(trim($_POST['title']));
        $description = htmlspecialchars(trim($_POST['description']));
        $author = htmlspecialchars(trim($_POST['author']));
        $date = htmlspecialchars(trim($_POST['date']));

        $filename = $_FILES['image']['name'];
        $filepath = 'uploads/' . $filename;

        if (empty($_FILES['image']['name'])) { 
            $filepath = $row['image'];

        }

        if ($title == '') {
            $errorTitle = 'Required Title';
        }
        if ($description == '') {
            $errorDes == 'Required Description';
        }
        if ($author == '') {
            $errorAuthor = 'Required Author';
        }
        if ($date == '') {
            $errorDate = 'Required Date';
        }

        if (!$title == '' && !$description == '' && !$author == '' && !$date == '') {
            if (!empty($_FILES['image']['name'])) {
                unlink($row['image']);
                move_uploaded_file($_FILES['image']['tmp_name'], $filepath);
            }
            $sql = "UPDATE blogs SET title = '$title', description = '$description', author = '$author', date = '$date', image = '$filepath' WHERE id = '$editId'";
            $result = $conn->query($sql);

            if ($result === TRUE) {
            header('location: ./index.php');
            exit();
        }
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
        margin: 30px;
    }
</style>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"] ?>?id=<?= $editId ?>" method="POST">
        <div class="mb-3">
            <label for="">Title</label>
            <input value="<?php echo $title ?>" type="text" placeholder="Enter your Title..." name="title" >
            <p><?php echo $errorTitle ?></p>
        </div>
        <div class="mb-3">
            <label for="">Description</label>
            <input value="<?php echo $description ?>" type="text" placeholder="Enter your Description..." name="description">
            <p><?php echo $errorDes ?></p>
        </div>
        <div class="mb-3">
            <label for="">Author</label>
            <input value="<?php echo $author ?>" type="text" placeholder="Enter your Author..." name="author">
            <p><?php echo $errorAuthor ?></p>
        </div>
        <div class="mb-3">
            <label for="">Date</label>
            <input value="<?php echo $date ?>" type="date" name="date">
        </div>
        <div class="mb-3">
            <button type="submit">Update</button>
        </div>
    </form>
</body>
</html>