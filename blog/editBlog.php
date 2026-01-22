<?php
require './conn.php';

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    echo $id;

    if($id){
        $sql = "SELECT * FROM blog WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        $blog = mysqli_fetch_assoc($result);
    }else{
       echo 'No result found';
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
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
    


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="seemore.php?id=<?php echo $blog['id'] ?>" method="POST">
        <div>
            <input type="text" name="title" value="<?php echo $blog['title'] ?>" >
        </div>
        <div>
            <input type="text" name="content" value="<?php echo $blog['content'] ?>">
        </div>
        <div>
            <input type="text" name="img" value="<?php echo $blog['img'] ?>">
        </div>

        <button type="submit">Update</button>
</form> 
</body>
</html>