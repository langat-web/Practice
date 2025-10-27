<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function sayHello(string $name)
    { return "Hello " . $name . "!";

    }
    $test = sayHello("manuu");
    echo $test;
    ?>
</body>
<br>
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
    function calculator(int $num01 , int $num02)
    {$result = $num01 + $num02;
        return $result;

    }
    $test = calculator(2,5);
    echo $test

    ?>
</body>
</html>