<?php 

 require './conn.php';

 if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $img = mysqli_real_escape_string($conn, $_POST['img']);

    $sql = "INSERT INTO blog (title, content, img) VALUES ('$title', '$content', '$img')";
     if(mysqli_query($conn, $sql)){
        header('location: index.php');
     }else{
        echo "Error: ". $sql. "<br>". mysqli_error($conn);
     };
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
    <form action="createBlog.php" method="POST">
        <div>
            <input type="text" name="title" placeholder="enter title">
        </div>
        <div>
            <input type="text" name="content" placeholder="enter content">
        </div>
        <div>
            <input type="text" name="img" placeholder="enter img">
        </div>

        <button type="submit">Submit</button>
    </form>
</body>
</html>