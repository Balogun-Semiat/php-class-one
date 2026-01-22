<?php

require 'conn.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);

if($id){
    $sql = "SELECT * FROM blog WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $blog = mysqli_fetch_assoc($result);
}else{
   echo 'No result found';
}



if(isset($_POST['update'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $img = mysqli_real_escape_string($conn, $_POST['img']);

   $sql = "UPDATE blog SET title='$title', content='$content', img= '$img' WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if($result){
        header('location:index.php');
        exit();
    }else{
        echo 'Error: ' . mysqli_error($conn);
    }
}

if(isset($_POST['delete'])){
    $id = mysqli_real_escape_string($conn, $_POST['id_to_delete']);
    $sql = "DELETE FROM blog WHERE id=$id";
    $result = mysqli_query($conn, $sql);
    if($result){
        header('location:index.php');
        exit(); 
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
<body>
    <div>
        <img src="<?php echo $blog['img'] ?>"  style="width: 300px;" alt="">
        <h2><?php echo $blog['title'] ?></h2>
        <p><?php echo $blog['content'] ?></p>
        <a href="index.php"><button>Go to home</button></a>

        <!-- <a href="editBlog.php?id=<?php echo $blog['id'] ?>"><button>Edit post</button></a> -->
    </div>


     <form action="seemore.php?id=<?php echo $blog['id'] ?>" method="POST">
        <div>
            <input type="text" name="title" value="<?php echo $blog['title'] ?>" placeholder="enter title">
        </div>
        <div>
            <input type="text" name="content" value="<?php echo $blog['content'] ?>" placeholder="enter content">
        </div>
        <div>
            <input type="text" name="img" value="<?php echo $blog['img'] ?>" placeholder="enter img">
        </div>

        <button type="submit" name="update">Update</button>
</form> 

<form action="seemore.php?id=<?php echo $blog['id'] ?>" method="POST">
        <div>
            <input type="hidden" name="id_to_delete" value="<?php echo $blog['id'] ?>">
        </div>

        <button type="submit" name="delete">Delete</button>
</form> 

</body>
</html>