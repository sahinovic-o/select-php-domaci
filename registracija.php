<?php

require_once "baza.php";

if(!isset($_POST["email"]) || empty($_POST["email"])){
    die("Niste upisali email");
}

if(!isset($_POST["sifra"]) || empty($_POST["sifra"])){
    die("Niste upisali sifru");
}

$email = $_POST["email"];
$sifra = $_POST["sifra"];

$baza->query("INSERT INTO korisnici (email, sifra) VALUES('$email', '$sifra')");