<?php
echo "FILE";
echo "<br>";
$plik = file('nowy.txt'); // plik z jakimś tekstem

// !!! plik tekstowy musi być w htdocs

print_r($plik[0]); // za pomocą print_r możemy wyświetlić wiersz naszego dokumentu
echo "<br>";
print_r($plik[1]);
echo "<br>";
print_r($plik[3]);
echo "<br>";
echo count($plik); // pokazuje ile plik ma wierszy
echo "<br>";
echo "FILE";

echo "<br>";
echo "<br>";
echo "EXPLODE";

echo "<br>";
$tekst = "Ala ma kota"; // zmiena z tekstem
$tab = explode(' ',$tekst); // zmiena z warunkiem explode
print_r($tab[0]); // w taki sposób możemy podzielić tekst w zależność od jakiegoś znaku
echo "<br>";
print_r($tab[2]);


echo "<br>";

$tab_2 = explode('a',$tekst);
print_r($tab_2[0]);
echo "<br>";
print_r($tab_2[1]); // jak widzisz nie łapie spacji tylko tekst
echo "<br>";
print_r($tab_2[2]);
echo "<br>";
echo $tab_2[2]; // tak też można
echo "<br>";
echo "EXPLODE";

echo "<br>";
echo "<br>";



echo "IMPLODE";
echo "<br>";
$data = [20,07,1987]; // lub
/*
$data[0] = 20;
$data[1] = 07;
$data[2] = 1987;
*/
$wyswietl_date = implode(' - ',$data);

print_r($wyswietl_date);
echo "<br>";
echo $wyswietl_date," rok";
echo "<br>";
echo "IMPLODE";
echo "<br>";

echo "<br>";
echo "ZADANIE";
echo "<br>";

$tekst_2 = "Kuba ma cos i to lubi";

$explo = explode(' ',$tekst_2);
echo $explo[0];
echo $explo[1];
echo $explo[2];
echo $explo[3];
echo $explo[4];
echo $explo[5];

$implo = implode(" ",$explo);
echo "<br>";
print_r($implo[0]);
print_r($implo[1]);

echo "<br>";
echo "ZADANIE";
echo "<br>";



echo "<br>";
echo "STRPOS";
echo "<br>";

$tekst_3 = "Uczę sie dobrze mam same dobre oceny";

$str = strpos($tekst_3,'dobre'); // sprawdza czy dany tekst zawiera jakieś słowo lib cokolwiek

if($str==true){
    echo $tekst_3;
} else {
    echo "Tekst zawiera kłamstwo";
}

echo "<br>";
echo "STRPOS";
echo "<br>";

// strtoupper strtolower






?>