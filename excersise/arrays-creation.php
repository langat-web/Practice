<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $fruits = [
        "Apple", //0
        "Banana", //1
        "Chery" //2
    ];

    $fruits[]="örange";
    
    echo$fruits[3];
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $task = [
        "laundry" =>"Daniel",
        "trash"  =>"Frida",
        "vacuum"  =>"Basse",
        "dishes"  =>"Bella"
    ];
    print_r ($task);
    ?>
</body>
</html>
<br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $fruits = ["Apple","banana","cherry"];
    $test = ["mango" , "strawberry"];

    array_splice($fruits ,2 ,0 ,$test);
    print_r($fruits);
    ?>
</body>
</html>
<br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $food = [
        "fruits" => array("apple","banana","chery"),
        "meat" => array("chicken","fish",),
        "vegetables" => array("cucumber","carrott",),
    ];
    echo $food["vegetables"][0];
    ?>
</body>
</html>