
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    try{
        require_once "dbh.inc.php";
      
        $query = " INSERT INTO users (username,password,email) VALUES (:username, :password, :email);";
        
        $stmt = $pdo->prepare($query);
     
        $stmt->bindparam(":username",$username);
        $stmt->bindparam(":password",$password);
        $stmt->bindparam(":email",$email);
     
        $stmt->execute();
     
        $pdo = null;
        $stmt = null;
     
        header ("Location: ../index.php");
       die ();
    }catch (PDOException $e) {
        die ("query failed: " . $e->getmassage());
    
    
    }
}
else {
    header ("Location: ../index.php");
}


/*if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];

    try{
       require_once "dbh.inc.php";

       $query = "INSERT INTO users (username, pwd, email) values (?, ?, ?);";

       $stmt = $pdo->prepare($query);

       $stmt->execute([$username, $pwd, $email]);

       $pdo = null;
       $stmt = null;

       header("location: ../index.php");

       die();
    } catch(PDOException $e) {
        die("query failed: " . $e->getMassage());

    }
}else {
    header("location: ../index.php");
}*/
