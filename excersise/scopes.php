<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $test = "Daniel";

    function myfunction()
    {  
        // Declare the stactic variable
        $staticvar = 0;

        // increment the static variable
        $staticvar++;
         
        // use the static variable
        return $staticvar; 
    }
    echo myfunction();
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
    class myclass
    {  
        // Define a class variable
        public $classvar = "Hello,world!"; 
        
        // Define a class mymethod
        public function mymethod()
        {
            // use the class variable
            echo $this->classvar; //output: Hello,world!
        }
    }
    
    ?>
</body>
</html>
