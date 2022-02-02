<?php
// trójkąt



    $wysokosc = 16;
    $symbol = '*';
    $bombka_symbol = 'o';
    $bombka = rand(1,2);

echo '<pre>';

if($bombka == 1){
    echo '<pre>';
    for($i=1;$i<$wysokosc;$i++){
            for($j=1; $j<=$wysokosc - $i; $j++){
                echo ' ';
            }
            for($e=1; $e<= 2 * $i -1; $e++){
                 echo $bombka_symbol;
            }
        echo '<br>';
    }
    echo '</pre>';
} else {
    echo '<pre>';
    for($i=1;$i<$wysokosc;$i++){
            for($j=1; $j<=$wysokosc - $i; $j++){
                echo ' ';
            }
            for($e=1; $e<= 2 * $i -1; $e++){
                 echo $symbol;
            }
        echo '<br>';
    }
    echo '</pre>';
}














$liczba = 16;
$wysokosc = 4;
echo "Zadanie 2 odwrócony trójkąt:<br><br>";
for($i=$wysokosc;$i>=1;$i--){
    for($j=1;$j<=$wysokosc-$i;$j++){
        echo "&nbsp&nbsp&nbsp&nbsp";
    }
    for($e=0; $e<$i*2-1;$e++){
        $liczba--;
        // jeśli liczba jest mniejsza od 10, dodaj 0
            if($liczba%2==0) {
                if($liczba<10){
                    echo "<b>0$liczba; </b>";
                } else {
                    echo "<b>$liczba; </b>";
                }
            } else if($liczba<10){
                echo "0$liczba; ";
        }  else {
        echo "$liczba; ";
        }
    }
    echo "<br>";
}













//H
for($row=0; $row<7; $row++) // wysokość będzie 7 gwiazdek odpowiada góra dół
{
    for($column=0; $column<=7; $column++)  // szerokość będzie 5 gwiazdek
    {
        if(($column == 1 or $column == 5) or ($row == 3 and $column > 1 and $column < 6)) // to co chcesz wyświetlić prawo lewo
            echo '*';
             else
            echo "&nbsp";
    }
    echo '<br>';
}
echo '<br>';










//T
for($row=0; $row<7; $row++)
{
    for($column=0; $column<=7; $column++)
    {
        if(($column == 3) or ($row == 0 and $column > 0 and $column < 6))
            echo '*';
             else
            echo "&nbsp";
    }
    echo '<br>';
}













//M
for($row=0; $row<7; $row++)
{
    for($column=0; $column<=7; $column++)
    {
        if(($column == 1 or $column == 5) or ($row == 2 and $column > 4 and $column < 4))
            echo '*';
             else
            echo "&nbsp";
    }
    echo '<br>';
}
echo '</pre>';
?>
