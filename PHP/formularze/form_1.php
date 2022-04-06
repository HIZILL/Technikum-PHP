<?php

$li_1 = $_GET['Pierwsza'];
$li_2 = $_GET['Druga'];
$znak = $_GET['Znak'];

if(!empty($li_1) || !empty($li_2)){
switch($znak){

    case'+':
        $wynik = $li_1+$li_2;
        echo $wynik;
        break;
    case'-':
        $wynik=$li_1-$li_2;
        echo $wynik;
        break;

    case'*':
        if($li_1 != 0 || $li_2 != 0){
            $wynik=$li_1*$li_2;
        echo $wynik;

        } else{
            echo 'Nie mnozymy';
        }


        break;

        case'/':
            if($li_1!=0 || $li_2!=0 ){
                $wynik=$li_1/$li_2;
            echo $wynik;

            } else {
                echo 'Nie dzielimy';
            }
            break;
}
} else{
    echo 'cosss'.'<br>';
    echo '<a href="http://127.0.0.1/zadanie_1.html">COSSS</a>';
}

?>