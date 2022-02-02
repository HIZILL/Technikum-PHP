

<?php

$data = new DateTime('today');

$rok = $data->format('Y');
$mie = $data->format("m");
$dzien = $data->format("D");
$dzi = $data->format("d");


$days = [
    "Mon" => "Poniedziałek",
    "Tud" => "Wtorek",
    "Wed" => "Środa",
    "Thu" => "Czwartek",
    "Fri" => "Piątek",
    "Sat" => "Sobota",
    "Sun" => "Niedziela",
];

$months = [
    "01" =>"Styczeń",
    "02" => "Luty",
    "03" => "Marzec",
    "04" => "Kwiecień",
    "05" => "Maj",
    "06" => "Czerwiec",
    "07" => "Lipiec",
    "08" => "Sierpień",
    "09" => "Wrzesień",
    "10" => "Październik",
    "11" => "Listopad",
    "12" => "Grudzień",
];


echo "Dzisiaj jest: ".$dzi."-".$days[$dzien]."-".$months[$mie]."-".$rok;



?>

