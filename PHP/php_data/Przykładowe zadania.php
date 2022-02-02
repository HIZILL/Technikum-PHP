
<head>
    <style>
        .a{
            background-color: red;
        }
        </style>
</head>

<?php

// Wyliczenie trochę lepsze
// $d = 86400;
// $dzien = strtotime("31.03.2010");

// echo '<table border="1px">';
// for ($wiersz=1;$wiersz<=5;$wiersz++){
//     echo '<tr>';
//     for($kolumna=1;$kolumna<=6;$kolumna++){
//         $dzien = $dzien + $d;
//         if (date("D",$dzien)=="Fri"){
//             echo '<td style="background-color: red">'.date("d",$dzien).'</td>';
//         } else {
//         echo '<td>'.date("d",$dzien).'</td>';
//         }
//     }
//     echo '</tr>';
// }
// echo '</table>';



// // Wyliczanie dni z danego miesiąca
// $dzien = strtotime("31.03.2010");
// $d = 86400;
// $color = "red";

// for($i=1;$i<=30;$i++){
// if (date(" D ",$dzien)== 'Mon'){
// $dzien = $dzien +$d;
// echo date(" D ",$dzien).'<br>';
// } else {
//     $dzien = $dzien +$d;
//     echo date(" D ",$dzien);
// }
// }




// //zadanie 1
// $d = new DateTime("20.10.2010");

// $rok = $d->format('Y');
// $mie = $d->format("m");
// $dzien = $d->format("d");

// echo "Poniedziałek ".$dzien." ".$mie." ".$rok." roku";

// echo "<br>";
// echo "<br>";


// // zadanie 2
// $data_2= "20.04.2010";
// $dn = 74;
// $nowa_data2 = date("d.m.Y",(strtotime($data_2))+(60*60*24*$dn));
// echo "Stara data: ".$data_2."<br>";
// echo "Za 74 dni będzie: ".$nowa_data2;
// echo "<br>";
// echo "<br>";


?>