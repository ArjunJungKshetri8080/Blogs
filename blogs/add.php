<?php  
    session_start();
    include '../dbconnection.php';
    $errorTitle = $errorDescription = $errorAuthor = $errorImg = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date = $_POST['date'];
        $author = $_POST['author'];

        $image = $_FILES['image'];
        
        $filename = $image['name'];
        $filepath = 'uploads/'. $filename;
        
        if ($title == '') {
            $errorTitle = 'Fill the name';
        }
        if ($description == '') {
            $errorDescription = 'Fill the name';
        }
        if ($author == '') {
            $errorAuthor = 'Fill the name';
        }
        if (isset($image['name'])) {
            $errorImg = 'Image is required';
        }


        if (!$title == '' && !$description == '' && !$author == '' && isset($image)) {
            if (move_uploaded_file($image['tmp_name'], $filepath)) {
            
            $sql = "INSERT INTO blogs (title, description, author, date, image) VALUES ('$title', '$description', '$author', '$date', '$filepath')";
            $result = $conn->query($sql);

            if ($result === TRUE) {
                $_SESSION['name'] = $title;
                $_SESSION['description'] = $description;
                $_SESSION['author'] = $author;
                $_SESSION['date'] = $date;
                header('location: ./index.php');
            }
        } else {
            echo 'Something went wrong.';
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

    .mb-3 p {
        color: red;
    }
</style>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"] ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="">Title</label>
            <input type="text" placeholder="Enter your Title..." name="title" >
            <p><?php echo $errorTitle ?></p>
        </div>
        <div class="mb-3">
            <label for="">Description</label>
            <input type="text" placeholder="Enter your Description..." name="description">
            <p><?php echo $errorDescription ?></p>
        </div>
        <div class="mb-3">
            <label for="">Author</label>
            <input type="text" placeholder="Enter your Author..." name="author">
            <p><?php echo $errorAuthor ?></p>
        </div>
        <div class="mb-3">
            <label for="">Date</label>
            <input type="date" name="date">
        </div>
        <div class="mb-3">
            <input type="file" name="image">
            <p><?php echo $errorImg ?></p>
        </div>
        <div class="mb-3">
            <button type="submit">Submit</button>
        </div>
    </form>
</body>
</html>

