<?php

require_once "baza.php";

$rezultat = $baza->query("SELECT * FROM korisnici");

// var_dump($rezultat);

if($rezultat->num_rows > 0){
    echo "Nasli smo broj korisnika: $rezultat->num_rows";
    $korisnici = $rezultat->fetch_all(MYSQLI_ASSOC);
    
    foreach($korisnici as $korisnik){
        echo $korisnik["email"];
    }


}else {
    echo "Nismo nasli niti jednog korisnika";
}