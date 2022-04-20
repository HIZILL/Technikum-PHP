<?php


// LINKI I ICH FUNKCJIE
$string = '<a href="adres">Niebezpieczny link</a>';

$string_h = htmlspecialchars($string);
$string_t = strip_tags($string);

echo $string." <b>Bez niczego</b>"."<br>";

echo $string_h." <b>Z htmlspecialchars</b>"."<br>";

echo $string_t." <b>Z strip_tags</b><br>";


echo "<br><br><br>";











// NAUCZ SIĘ filtrów walidacji FILTER_VALIDATE
// filtry walidacji nie wpływają na zmienne tylko je prawdzają czy spełniają jakieś warunki

// Sprawdza czy zmienna to liczba czy int
$liczba = 100;
if(filter_var($liczba,FILTER_VALIDATE_INT)){
 echo "To jest liczba<br>";
} else {
    echo "To nie jest liczba<br>";
}



$string = 'COS@vp.pl';
if(filter_var($string,FILTER_VALIDATE_EMAIL)){
    echo 'To jest email<br>';
} else {
    echo 'To nie jest email<br>';
}



$bool = "true"; // przy false zwraca to nie jest boolean. Zwróć uwage na to co dana validacja rzeczywiście akceptuje

if(filter_var($bool, FILTER_VALIDATE_BOOLEAN)){
echo 'To jest boolean';
} else {
    echo 'To nie jest boolean';
}

// // WALIDACJE
// FILTER_VALIDATE_INT
// FILTER_VALIDATE_FLOAT
// FILTER_VALIDATE_IP
// FILTER_VALIDATE_STRING
// FILTER_VALIDATE_BOOLEAN
// FILTER_VALIDATE_EMAIL


// NAUCZ SIĘ filtrów FILTER_SANITIZE
// filtry sanitize

$liczba2 = "100";

$liczba_new = filter_var($liczba2,FILTER_SANITIZE_NUMBER_INT);

if(filter_var($liczba_new,FILTER_VALIDATE_INT)){
    echo '<br>filter_sanite';
} else {
    echo '<br>no filter';
}


// zmienne w filter_sanitize mozna wyświetlac za pomocą var_dump lub print_r nie są traktowane jako zwykłe stringi
// zmienne w filter_validate da sie wyświetlić pod warunkiem ,że spełniaja warunke np: są intami lub stringami oczywiscie tak samo jak filter saniteze przy pomocy print_r lub var_dump


// // SANITAZACJE
// FILTER_SANITIZE_NUMBER_INT
// FILTER_SANITIZE_NUMBER_FLOAT
// FILTER_SANITIZE_STRING
// FILTER_SANITIZE_BOOLEAN
// FILTER_SANITIZE_EMAIL
// FILTER_SANITIZE_URL
?>