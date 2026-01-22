<?php
    echo "Hello World" . '</br>';

    // Every code has to be ended with semicolon;

    //creating a variable with php, we use dollar sign $

    $name = "Balogun Semiat";
    $age = 14;
    $career = "Web dev";
    $best_friend = "Silex";

    echo $name . "</br>";

    echo "My name is $name". "</br>";

    $class = "php-class";

    echo "This is my first $class" . "</br>";
    

    // . notation or double quote " " (in place of backtick) is used to concatenate strings in php as in the above example
    echo "My name is ". $name . ". ". "I am " . $age . " years old ".", " . "I am into " . $career . " and my best friend is " . $best_friend . '</br>'; 

    if($age >= 18){
        echo "You are an adult". "</br>";
    } elseif($age >= 16 && $age < 18){
        echo "About to become an adult". "</br>";
    }else{
        echo "You are a child". "</br>";
    }

    $num = 8;
    echo $num . "</br>";
    echo $num += 8 . "</br>";
    echo $num += 8 . "</br>";
    echo $num += 8 . "</br>";
    echo $num += 8 . "</br>";
    echo $num += 8 . "</br>";

    $test = "comes from a server";
    // $newText = substr($test, 0, 4);
    // echo $newText. "</br>";
    
    $strReplace = str_replace("from", "to" , $test);
    echo $strReplace. "</br>";
    echo strlen($test);
    
?>

