<?php

session_regenerate_id(); // daje nowe id sesji
session_start();


echo session_id()."<br>";
session_regenerate_id();
echo session_id();






?>