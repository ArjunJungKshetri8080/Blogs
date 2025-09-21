<?php
    include './sidebar.php';
    include '../dbconnection.php';
    session_start();
    if(!isset($_SESSION["firstname"])){
            header('location: ../register.php');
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
    /* * {
        margin: 0;
        padding: 0;
    } */

    .sidebar {
        width: 200px;
        height: 100%;
        position: fixed;
        background-color: black;
        top: 0;
        left: 0;
    }

    .sidebar a {
        display: flex;
        padding: 20px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background-color: grey; 
    }

    .content {
        margin-left: 200px;
        padding: 20px;
        height: 100%;
    }

    .content p {
        font-size: 30px;
    }

    .mb-3 {
        margin-left: 200px;
        margin-bottom: 20px;
    }

    .addBlogs, .updateButton, .deleteButton {
        padding: 10px 15px;
        background-color: darkorange;
        border-radius: 20px;
        border: 0;
    }

    .updateButton {
        background-color: green;
    }

    .deleteButton {
        background-color: red;
    }

    .table {
        text-align: center;
    }

</style>
<body>
    <div>
            <div class='sidebar'>
        <a href="../dashboard.php">Dashboard</a>
        <a href="index.php" class="blogs" style="background-color: blue;">Blogs</a>
    </div>
    <div class="mb-3">
        <h1>Hello <?php echo $_SESSION['name']  ?></h1>
        
    </div>
    <div class='content'>
        <h1>Database Connection</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum illum mollitia sunt eius ipsa numquam nulla animi ipsum quam modi!</p>
    </div>
    
    <div class="mb-3">
        <div class="mb-3">
            <a href="./add.php"><button class="addBlogs">Add Blogs</button></a>    
        </div>
        <table border="4" class="table">

            <tr>
                <th>Id</th>
                <th>Title</th>
                <th>Description</th>
                <th>Author</th>
                <th>Date</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>

            <?php 
                $blogs = "SELECT * FROM blogs";
                $result = $conn->query($blogs);
                
                
                 while($row = $result->fetch_assoc()) { 
            ?>

            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['title'] ?></td>
                <td><?php echo $row['description'] ?></td>
                <td><?php echo $row['author'] ?></td>
                <td><?php echo $row['date'] ?></td>
                <td><img src="./uploads/nature.jpg<?php echo $row['image']; ?>" height="50px" width="50px" alt=""></td>
                <td><a href="./update.php?id=<?php echo $row['id'] ?>"><button class="updateButton">Update</button></a></td>
                <td><a href="./delete.php?id=<?php echo $row['id'] ?>"><button class="deleteButton">Delete</button></a></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="mb-3">
        <button><a href="../logout.php">Logout</a></button>
        </div>
    </div>
</body>
</html>

