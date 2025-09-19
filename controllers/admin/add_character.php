<?php
require('models/_db_connect.php');
require('models/character.php');
require('models/class.php');

$classes = fetchClasses();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = $_POST['name'];
  $classId = $_POST['classId'];
  if (!empty($name)) {
    addCharacter($name, $classId);
    header("Location: http://localhost/mini-RPG/index.php?page=character&classId=" . $classId);
  }
}

$template = "admin/add_character.php";
