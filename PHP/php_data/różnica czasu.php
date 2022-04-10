<?php

$data_2 = date("d.m.Y",strtotime("02.05.2019"));

$data_zm = date("d.m.Y",strtotime("01.05.2019"));

$roznica = date(strtotime($data_2))-date(strtotime($data_zm));

echo $roznica;

if($roznica>0){
    echo 'data wieksza';

} else if($roznica==0){
    echo 'data równa';
} else {
    echo 'data mniejsza';
}


?>