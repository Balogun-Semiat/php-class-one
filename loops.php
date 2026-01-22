<?php
// echo "Hello";

$names = ["Semiat", "Balogun" , "Adijat", "Silex"];

// echo $names[0] . '</br>';
// echo $names[1] . '</br>';
// echo $names[2] . '</br>';
// echo $names[3] . '</br>';

for($i = 0; $i < 5; $i++)
echo "Hello world $i </br>";


for($i = 0; $i < count($names); $i++){
    // echo $names[$i]. '</br>';
    echo  '</br>';
}

$people = [
    [
        "name" => "Semiat",
        "age" => 14,
        "career" => "Web Dev",
        "friends" => ["Silex", "Remi", "Femi"],
        "city" => "Ibadan"
    ],
    [
        "name" => "Ola" ,
        "age" => 20 ,
        "career" => "Web Dev",
        "friends" => ["Silex", "Remi", "Femi"],
        "city" => "Lagos"
    ],
    [
        "name" => "Silex" ,
        "age" => 24,
        "career" => "Web Dev",
        "friends" => ["Silex", "Remi", "Femi"],
        "city" => "Abuja"
    ],
    [
        "name" => "Sewa",
        "age" => 18,
        "career" => "Web Dev",
        "friends" => ["Silex", "Remi", "Femi"] ,
        "city" => "Ogun"
    ]
];

for($i = 0; $i < count($people); $i++){
    echo "My name is {$people[$i]['name']}. I am {$people[$i]['age']} years old. I live in {$people[$i]['city']} 
    </br>";
}



?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <?php foreach ($people as $element) { ?> 
            <div style = "border: 1px solid red; padding: 10px; margin-bottom: 5px;">
            <h3><?php echo $element['name'] ?> </h3>
            <p><?php echo $element['age'] ?> </p>
            <p><?php echo $element['career'] ?> </p>
            </div>

        <?php }  ?>
    </div>
</body>
</html>
