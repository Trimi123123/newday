<?php

$host = "localhost";
$user = "root";
$psw = "";


try{

    $conn = new PDO ("mysql:host=$host;", $user , $psw);

    echo "Connected";
}catch(Exeption $e){
        echo "Not Connected";

}


     





?>