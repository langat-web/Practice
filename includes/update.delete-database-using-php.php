<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    try{
        require_once "dbh.inc.php";
      
        $query = " UPDATE users SET username = :username, password =:password, email = :email;";
        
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




if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    try{
        require_once "dbh.inc.php";
      
        $query = " DELETE  users SET username = :username, password =:password, email = :email;";
        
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
