<?php
// działanie funkcji
ECHO "ZADANIE Z BRAKIEM WARTOŚĆ";
echo "<br>";
function wyswietl_ponownie(){ // deklaracja funkcji
     echo "witam serdecznie";
     echo "prosze sie zajerestrowac";
}
?>
<?php
 wyswietl_ponownie(); // nie musisz pisać echo ponieważ w środku funkcji ono juz jest









echo "<br>";
echo "<br>";
echo "<br>";

echo "ZADANIE Z OBLICZENIAMI";
echo "<br>";
 function oblicz(){
     $a=6;
     $a+=5;
     $a++;
     return $a; // return - zwrócenie czyli funkcja oblicz( w tym przypadku ma wartość 9 i ją zwraca do ifa
 }
 if (oblicz()>5){
     echo "Funkcja zwraca wartość większa od 5";
 } else{
     echo "Wartość zwracana przez funkcje jest mniejsza od 6";
 }





 echo "<br>";
 echo "<br>";
 echo "<br>";
 echo "ZADANIE Z WARTOŚCIĄ";
 echo "<br>";
 function tresc_powitania(){
     return "witam wszystkich";
 }
 $powitanie = tresc_powitania();
 echo $powitanie;






 echo "<br>";
 echo "<br>";
 echo "<br>";
 echo "ZADANIE Z FUNKCJĄ KTÓRA PRZYJMUJE ARGUMENTY";
 echo "<br>";
 function przywitaj($imie){

    echo" Witaj ".$imie."!";
 }
 $imie = "Juzef";

 przywitaj($imie);






 echo "<br>";
 echo "<br>";
 echo "<br>";
 echo "ZADANIE Z FUNKCJĄ KTÓRA PRZYJMUJE ARGUMENTY I ZWRACA WARTOŚĆ";
 echo "<br>";

 function srednia($suma,$ilosc){ // () - oznaczają co wchodzi w skład funkcji średnia
     $srednia =$suma/$ilosc; // proste obliczenia
     return $srednia; // zwrócenie wartości
 }
 $a =65;
 $d =4;
 echo srednia($a,$d);





 echo "<br>";
 echo "<br>";
 echo "<br>";
 echo "ZADANIE Z FUNKCJA KTÓRA PRZYJMUJE ARGUMENTY - ANONIMOWE";
 echo "<br>";
function srednia_3(){
    print_r(func_num_args());
}
srednia_3(1,5,42);










echo "<br>";
echo "<br>";
echo "<br>";
echo "ZADANIE Z FUNKCJA KTÓRA PRZYJMUJE ARGUMENTY - ANONIMOWE 2";
echo "<br>";
function srednia_4()
{
    $total=0; // nie wpisujemy echo $total ponieważ ona należy do funkcji więc jak chcemy ja wyświetlić to wpisujemy nazwę funkcji echo srednia_4;
    foreach(func_get_args() as $value)
    {
        $total +=(int)$value;
    }
    return $total; // bedzie wynosiła 46

}
 echo srednia_4(1,2,3,4); // wpisujesz liczby do funkcji które potem się dodaja dzięki zmmiennej $total

 echo "<br>";
 echo "<br>";
 echo "<br>";
 echo "ZADANIE OD PANA NAPISZ PROGRAM KTÓRY OBLICZY ŚREDNIA NIE ZWAŻAJĄC UWAGĘ NA ILOŚĆ LICZB";
 echo "<br>";

 function suma_3(){
     $total_2=0;
    foreach(func_get_args() as $value_2){
       $total_2+=$value_2;
    }
    return $total_2/func_mun_args();
 }
 echo round(srednia(3,5,44),2);
 ?>