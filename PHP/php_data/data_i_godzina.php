<?php

TO ZADANIE CO NA OSTATNIEJ LEKCJI
$data="2017-09-18";

echo "Stara data: ".$data;

$nowadata=date("d-m-Y",strtotime($data));
// date musi być na początku
echo "<br>";
echo "Nowa data: ",$nowadata;


ILE DNI DO WAKACJI
$data = "2022-06-24";

$obecna_data= date("Y-m-d");

$pozostalo=(strtotime($data))-(strtotime($obecna_data)/(60*60*24));

echo "Pozostało ".$pozostalo." dni do wakacji ".$data;


JAKA DANA BĘDZIE ZA DANĄ ILOŚĆ DNI
$dni=54;

$data = date("Y-m-d");

$wynik = date("Y-m-d",(strtotime($data))+(60*60*24*$dni));

             echo "za ".$dni." będzie ".$wynik;










?>