<?php

session_start();
session_unset();
sessin_destroy();

header("location: ../index.php");
die();