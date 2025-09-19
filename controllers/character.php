<?php

require('models/_db_connect.php');
require('models/character.php');
require('models/class.php');

$class = fetchClass($_GET['classId']);
$chars = fetchChars($_GET['classId']);

$template = 'character.php';