<?php

require_once __DIR__ ."/vendor/autoload.php";
use Controller\Beach_Buggy_Controller;
use View\VistaBeachBuggy;


$vista = new VistaBeachBuggy();
$controller = new Beach_Buggy_Controller($vista);
$controller -> demostrar();