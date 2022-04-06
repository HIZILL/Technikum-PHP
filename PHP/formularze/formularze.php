<?php

// // Prosty sposób na pokazadanie pokazanie danych
// echo "Twoje dane: "."<br>";
// echo 'Klasa: '.$_GET["tek_1"]."<br>";
// echo 'Imie: '.$_GET["tek_2"]."<br>";
// echo "Nazwisko: ".$_GET["tek_3"];

// // Pokazuje błąd jak nie uzupełnisz jakiś pól nie widzisz ich link do formularza
//  if( empty($_GET['tek_1']) || empty($_GET['tek_2'])||empty($_GET['tek_3'])
//  ){
//      echo "<p><a href=\"for.html\">Powrót do formularza</a><p>";
//      echo "Nie wypełniłeś wszystkich pól";
//  }
//      else if(isset($_GET['submit']))

// {
//  echo "Twoje dane: "."<br>";
//  echo 'Klasa: '.$_GET["tek_1"]."<br>";
//  echo 'Imie: '.$_GET["tek_2"]."<br>";
//  echo "Nazwisko: ".$_GET["tek_3"];
//  // Jak chcemy cos wyświetlić to piszemy echo $_GET["liczba_1"]; GET lub POST zazleży od formularza i NAME INPUTA
// }



// Tworzenie formularza z przekierowaniami na strony
if($_POST['liczba_1']*$_POST['liczba_2']>=100 and $_POST['liczba_1']*$_POST['liczba_2']<200){
    header('Location: https://www.zsti.gliwice.pl/');


} if($_POST['liczba_1']*$_POST['liczba_2']>=200 and $_POST['liczba_1']*$_POST['liczba_2']<300){
    header('Location: https://www.w3schools.com/');

} if($_POST['liczba_1']*$_POST['liczba_2']>=300){
    header('Location: https://www.youtube.com/');

} if($_POST['liczba_1']*$_POST['liczba_2']<100) {
    echo "Nigdzie nie idziesz!!";
}

// TAK TEZ MOZNA
if($_POST['liczba_1']*$_POST['liczba_2']>=100 and $_POST['liczba_1']*$_POST['liczba_2']<200){
    header('Location: https://www.zsti.gliwice.pl/');

}  if($_POST['liczba_1']*$_POST['liczba_2']>=200 ){
    header('Location: https://www.w3schools.com/');

    if($_POST['liczba_1']*$_POST['liczba_2']>=300){
        header('Location: https://www.youtube.com/');
    }
}
else {
    echo 'mniejsz 100';
}


// DODAWANIE SESJI I CIASTECZEK
echo $_POST['liczba_1']."<br>";
echo $_POST['liczba_2']."<br>";

echo '<br>';


// setcookie("Pierwsza",$_POST['liczba_1'],time()+300);
// setcookie("Druga",$_POST['liczba_2'],time()+300);
// echo $_COOKIE['Pierwsza']."<br>"; // Musisz drugi raz odświerzyć żeby nie było błędu
// echo $_COOKIE['Druga']."<br>"; // Musisz drugi raz odświerzyć żeby nie było błędu


// echo "<br>";


session_start();


$_SESSION['Pierwsza'] = $_POST['liczba_1'];
$_SESSION['Druga'] = $_POST['liczba_2'];

echo $_SESSION['Pierwsza'] = $_POST['liczba_1']."<br>";
echo $_SESSION['Druga'] = $_POST['liczba_2']."<br>";








?>