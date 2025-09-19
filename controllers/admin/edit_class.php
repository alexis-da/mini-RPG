<?php

require('models/_db_connect.php');
require('models/class.php');

$class = fetchClass($_GET['classId']);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = $_POST['name'];
  if (!empty($name)) {
    editClass($class['id'], $name);
    header("Location: http://localhost/mini-RPG/index.php?page=admin/dashboard");
  }
}

$template = "admin/edit_class.php";