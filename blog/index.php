<?php

    // echo "My name is nskskkjd";

    $serverName = 'localhost';
    $userName = 'Semiat';
    $password = '12345';
    $dbName = 'first-class';


    $conn = mysqli_connect($serverName, $userName, $password, $dbName);

    if(!$conn){
        die . mysqli_connect_error($conn);
    }

    $sql = "SELECT * FROM blog";

    $result = mysqli_query($conn, $sql);

    if($result){
        $blogs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php include './header.php'; ?>
    <div>
        
        <?php foreach($blogs as $blog){   ?>
            <div>
                <img style='width: 200px' src="<?php echo $blog['img'] ?>" alt="">
                <h2><?php echo $blog['title']?></h2>
                <p><?php echo $blog['content']?></p>
                <a href="seemore.php?id=<?php echo $blog['id'] ?>"><button>See more...</button></a>
            </div>
            <hr>
        <?php } ?>
    </div>
    <?php include './footer.php'; ?>
</body>
</html>