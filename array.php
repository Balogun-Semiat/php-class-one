<?php
    //types of array in php
    //index array
    $name = ["Semiat", "Wunmi", "Sola"];
    
    $numbers = array(1, 2, 3, 4, 5); //arrays can also be created this way but it is not common

    echo $name[0] . "</br>";
    echo $name[1] . "</br>";
    echo $name[2] . "</br>";
    echo $numbers[2] . "</br>";
    echo $numbers[3] . "</br>";
    echo $numbers[4] . "</br>";

    array_push($name, "Femi", "Remi", "Sewa");
    echo $name[3] . "</br>";
    array_pop($name);

    //to show an array
    print_r($name);


    //associative array is just like object in js

    $person = [
        "name" => "Semiat",
        "age" => 14,
        "career" => "Web Dev",
        "friends" => ["Silex", "Remi", "Femi"]
    ];

    echo $person["name"] . "</br>";
    echo $person["age"] . "</br>";
    echo $person["career"] . "</br>";

    array_push($person, ["city" => "Ibadan"]);
    print_r($person);

    //multi-dimensional array, like array of objects

    $people = [
        [
            "name" => "Semiat",
            "age" => 14,
            "career" => "Web Dev",
            "friends" => ["Silex", "Remi", "Femi"]
        ],
        [
            "name" => "Ola" . '</br>',
            "age" => 20 . '</br>',
            "career" => "Web Dev" . '</br>',
            "friends" => ["Silex", "Remi", "Femi"]
        ],
        [
            "name" => "Silex" ,
            "age" => 24,
            "career" => "Web Dev",
            "friends" => ["Silex", "Remi", "Femi"]
        ],
        [
            "name" => "Sewa",
            "age" => 18,
            "career" => "Web Dev",
            "friends" => ["Silex", "Remi", "Femi"] 
        ]
    ];

        print_r($people[1]);
        print_r($people[1]['age']);

?>