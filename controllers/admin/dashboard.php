<?php

require('models/_db_connect.php');
require('models/class.php');
require('models/character.php');

if ($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_POST['id_class'])) {
  $id = $_POST['id_class'];
  if (!empty($id)) {
    deleteClass($id);
  }
}

if ($_SERVER['REQUEST_METHOD'] == "POST" && !empty($_POST['id_char'])) {
  $id = $_POST['id_char'];
  if (!empty($id)) {
    deleteChar($id);
  }
}
$classes = fetchClasses();
$chars = fetchAllChars();

$template = 'admin/dashboard.php';