<?php

$login = $_POST['login'];
$login_2 = 'edward';

$data = $_POST['data'];
$data_2 = date("d.m.Y",strtotime($data));

$data_zm = date("d.m.Y",strtotime("01.05.2019"));

if($login=="" || $data==""){
    echo 'nie dobrze';
} else{

    if($login==$login_2 and date(strtotime($data_2))>date(strtotime($data_zm))){
        echo 'Te same imie data wieksza';
    }

    if($login==$login_2 and date(strtotime($data_2))<date(strtotime($data_zm))){
        echo 'Te same imie data mniejsza';
    }



    if($login!=$login_2 and date(strtotime($data_2))>date(strtotime($data_zm))){
        echo 'Inne imie data większa';
    }

    if($login!=$login_2 and  date(strtotime($data_2))<date(strtotime($data_zm))){
        echo 'Inne imie data mniejsza';
    }

}
?>

