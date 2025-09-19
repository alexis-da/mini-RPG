<?php

require('models/_db_connect.php');
require('models/character.php');

$char = fetchChar($_GET['characterId']);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = $_POST['name'];
  $atk = $_POST['atk'];
  $pv = $_POST['pv'];
  $xp = $_POST['xp'];
  if (!empty($name)) {
    editCharacter($char['id'], $name, $atk, $pv, $xp);
    header("Location: http://localhost/mini-RPG/index.php?page=admin/dashboard");
  }
}

$template = "admin/edit_character.php";