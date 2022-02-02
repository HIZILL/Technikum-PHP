Wygląd kodu
<?php
kod
?>

Pojawianie się komend
<?php
echo 'kot';
// Pojawi sie kot nie ma to znaczenia czy uzyjesz " " czy ' '. Nie wolno wpisywać np: "kot' lub 'kot".
?>

Zmienne
$ - znak tablic

Komentarze
<?php

   echo "Test komentarzy";
/*
Tu jest początek komentarza
   tu dalej trwa
   a tu się kończy
*/
?>

LUB
<?php

   echo "To jest test komentarzy"; // Ta metoda znana jest z języków C/C++

   echo "A to drugi test"; # A ta z powłok Uniksowych

?>










Tablica w PHP wyświetlanie jednej wartość z tablicy
<?php
$a = array(10,20,30); //tablica indeksowa od 0.wywołujemy zmienne za pomocą indeksów
$a1 = array('a'=>10, 'b'=>20, 'c'=>30); // tab asocjacyjna wywołujemy zmienne za pomocą nazw ,które nadaliśmy innej zmiennej.
echo $a[1];
echo $a1['a'];
//pojawi się 2010
?>









Zmiana wartość tablicy
<?php
$tab = array('Ania', "Bartek", "Elżbieta"); // tab indeksowa
/*
Tą tablice z góry mogę zapisać jako
$tab[0]= 'Ania';
$tab[1]= 'Bartek';
$tab[2]= 'Elżbieta';
*/

echo $tab[0];
echo $tab[1];
echo $tab[2];

echo ('<br>');

echo $tab[0];
echo $tab[1];
$tab[2]= "Michał"; //Zmianna wartość
echo $tab[2];







$a1 = array('a'=>10, 'b'=>20, 'c'=>30); // tab asocjacyjną
echo $implode_result=implode(' ', $a1);

echo ('<br>');






// Drugi sposób tworzenia tab asocjacyjnej
$a2['a'] = 10;
$a2['b'] = 20;
$a2['c'] = 30;
echo $implode_result=implode(' ', $a2);
?>


















Tablica w PHP wyświetlanie kilku wartość z tablicy
<?php
$a = array(10,20,30); //tablica indeksowa od 0

echo "$a[0] $a[1] $a[2]"; //pojawi się 10 20 30
?>

LUB

<?php
$a= array(10,20,30);
 echo $implode_result = $implode(" ", $a) //Pojawi się 10 20 30
  //można zapisać jako $a=[10,20,30];
?>












Tablica w PHP wyświetlanie warunku
<?php
$a = array(3=>10, 2=>'12', 1=>0);
foreach ($a as $key=>$value)
    echo $key ."=>".$value.'<br>';
/* pojawi się
3=>10<br>2=>12<br>1=>0
*/
?>











Tablica w PHP wyświetlanie wyników z tablicy
<?php
$a = array (3=>10, 2=>'12', '1'=>0);
foreach ($a as $value)
{
echo $value ,",";
}
//Pojawi się 10,12,0
?>














Tablice w PHP inny sposób ich zapisywania
<?php
$x[] = 10;
echo $x[0];
// to samo: $x= array (10);
?>














Tabica w PHP pokazanie całej
<?php
$a = array(3=>10, 2=>'12', 1=>0); //tab asocjacyjny
print_r($a); // pojawki się Array ( [3] => 10 [2] => 12 [1] => 0 )funkcje deweloperskie nie widoczne dla zwykłego użytkownika
var_dump($a); // pojawi się array(3) { [3]=> int(10) [2]=> string(2) "12" [1]=> int(0) } funkcje deweloperskie nie widoczne dla zwykłego użytkownika + typy zmiennych
?>

















Tablica w tablicy. Pokaz wartość
<?php
$a =array (array (1,2), array(3,4));
foreach ($a as $nowa)
{
   echo " "; // spowoduje to wynik: 12 34

    foreach ($nowa as $cos)
    {
       echo " "; // spowoduje to wynik: 1 2 3 4
        echo "$cos";
    }
}
// wyjdzie nam 1234
// jedno z drugim 1 2  3 4
?>


















Tablica HTML w PHP
1x2 lub 2x1
<?php
$b = array (104,32,5); //wierszowo i kolumonowo
echo ('<table border="12">');
echo ('<tr>'); // Wierszowo
foreach ($b as $ad)
{echo ('<tr>'); // kolumonowo
   echo('<td>');
   echo $ad;
   echo('</td>');
   echo ('</tr>'); // kolumnowo
}
echo ('</tr>'); //wierszowo
echo('</table>');

// jedno i drugie da kolumnę

?>










Tablica 3x3
<?php
$b = array(array(104,32,5),array(2,42,"-"),array("-","-",1));
echo ('<table border="10">');

foreach ($b as $b2)
{ echo ('<tr>');
    foreach ($b2 as $b3)
    {
       echo "<td>$b3</td>";
    }
    echo ('</tr>');
}

echo('</table>');









Tablica która jest kolorowa
$kolumna=1;
$wiersz=1;
$liczba=40;
$color="green";
$color_2="red";
echo "<table border=1>";

for($kolumna=1;$kolumna<=10;$kolumna++){ // wiersz
echo "<tr>";

for($wiersz=1;$wiersz<=10;$wiersz++){ // kolumna


if($liczba%3==0){
echo '<td style="background-color: '.$color.';">'.$liczba.'</td>';
} else if($liczba%3==1 and $liczba%4==1){
echo '<td style="background-color: '.$color_2.';">'.$liczba.'</td>';
}
else{
echo "<td>".$liczba."</td>";
}
$liczba++;
}

}
/*
Jak tworzyć takie tablice

1. Twórz kolumnowo czyli tak aby w jednym wierszu było to co masz w array.
2. Używaj raz echo('<tr>') przed drugim foreach i na konicu wszystkiego.
3. $value, print_r(), var_dump(), $key nie działa
*/
?>










IF (Skomplikowany)
<?php
$a= 6;
$b= 5;
$c= 7;
$d= 6;
$e= 6;

if(($a>$b|| $a>$c)&& $d==$e)
echo 'Zmienna a jest większa od zmiennej b a zmienna d jest równa e';
?>

IF (Skrócony)
<?php
$x=10;
echo 10==$x ? 'Yes':'No'; //instrukcja warunkowa
?>

Nie pokazuje byków
<?php
error_reporting(0); // nie pokazuje bledow
   echo '1';

echo $z;
require('prob2.php');
/*
Z error_reporting(0); pojawi się tylko 1

Bez error_reporting(0); pojawi się
1
Warning: Undefined variable $z in C:\XAMPP\htdocs\przyklad.php on line 34

Warning: require(prob2.php): Failed to open stream: No such file or directory in C:\XAMPP\htdocs\przyklad.php on line 35

Fatal error: Uncaught Error: Failed opening required 'prob2.php' (include_path='\xampp\php\PEAR') in C:\XAMPP\htdocs\przyklad.php:35 Stack trace: #0 {main} thrown in C:\XAMPP\htdocs\przyklad.php on line 35
*/
?>











Funkcja define
<?php
define ('EMAIL','zsti@gliwce.pl'); //stała i jej wartość
echo EMAIL; //wyświetlanie wartość stałej
?>

SWITCH (Wykorzystanie z podawaniem liczby)
<?php
$b=0;
switch ($b){
   case 0:
       echo 'zero';
       break;
   case 1:
       echo 'jeden';
       break;
   case 2:
       echo 'dwa';
       break;
       default:
       echo 'podales liczbę spoza przedzialu 0 2';
}
?>

SORT I ASORT
<?php
$a10 = array('a'=>1,'b'=>9,'c'=>5,'d'=>7);
asort($a10); //sortuje tablicę w porządku rosnącym i utrzymuj powiązanie indeksu
print_r($a10);
echo ('<br>');
echo ('<br>');
sort($a10); //sortuje tablicę w miejscu według wartości w porządku rosnącym.
print_r($a10);
?>











