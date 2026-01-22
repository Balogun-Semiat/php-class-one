<!-- Forms are used to collect user input from a web page. PHP provides various mechanisms to handle form data, including:

    GET AND POST IN PHP
    These are special variables used to collect data from an html form. Data is sent to the file in the action attribute of <form>, <form action="receiving-form.php" method="POST">. it is most advisable to use post method bcs when using get method, whatever value we are submitting in the form is appended in the url.

isset() Function -->

<?php 
// if(isset($_POST['userName'])){
//     echo $_POST['userName'];
//     echo $_POST['email'];
//     echo $_POST['password'];
// }

$errors = [
    'userName' => '',
    'email' => '',
    'password' => ''
];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $userName = $_POST['userName'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(!$userName){
        $errors['userName'] = 'Username is required';
    }
    if(!$email){
        $errors["email"] = 'Email is required';
    }
     if(!$password){
        $errors['password'] = 'Password is required';
    }

    if($userName && $email && $password){
        echo "User Name: " .  $userName . '<br/>';
        echo "Email: ". $email . '<br/>' ;
        echo "Password:" . $password . '<br/>' ;
    }
}

    echo "{$_POST['lastName']} <br>";
    echo "{$_POST['age']} <br>";

    $item = 'Mango';
    $price = 10.55;
    $quantity = "{$_POST['quantity']} ";
    $total = null;
    $total = $quantity * $price;
     echo "You bought $quantity quantities of $item <br>";
     echo "Your total is $total"

?>

<form action="form.php" method="POST">
    <div>
        <input type="text" name="userName" value="<?php echo $userName ?>" >
        <p style="color: red;"><?php echo $errors['userName']; ?></p>
    </div>    
    <div>
        <input type="text" name="email" value="<?php echo $email ?>" >
        <p style="color: red;"><?php echo $errors['email']; ?></p>
    </div>

    <div>
        <input type="text" name="password" value="<?php echo $password ?>" >
        <p style="color: red;"><?php echo $errors['password']; ?></p>
    </div>    
   
    <button type="submit">Submit</button>
</form>

<form action="form.php" method="POST">
    <input type="text" name="age" 
    placeholder="enter your age">

    <input type="text" name="lastName" 
    placeholder="enter your last name">

    <input type="submit" value="Click me">
</form>


<form action="form.php" method="POST">
    <label for="quantity">QUANTITY</label> <br>
    <input style="border:2px solid black; margin-top: 2px" type="text" name="quantity"> <br>

    <input type="submit" value="Click me">
</form>

