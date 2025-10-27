<?php

$sensitivedata = "krossing";
$salt = bin2hex(random_bytes(16)); // Genarate random salt
$pepper = "Asecretepepperstring";


$datatohash = $sensitivedata . $salt . $pepper;
$hash = hash("sha256", $datatohash);

/*---*/
$sensitivedata = "krossing";

$storedsalt = $salt;
$storedhash = $hash;
$pepper = "Asecretepepperstring";

$datatohash = $sensitivedata . $salt . $pepper;

$verificationhash = hash("sha256", $datatohash);

if ($storedhash === $verificationhash){
    echo "the data are the same!";
}else {
    echo "the data are no the same!";
}

/*

$passwordsingup = "krossing";

$options = [
    'cost' =>12
]

$hashedpassword = password_hash($passwordsignup, PASSWORD_BCRYPT, $options);


$passwordlogin = "krossing";

if (password_verify($passwordlogin, $hashedpassword)){
    echo "they are the same";
}else {
    echo "the are not the same";
}
    */