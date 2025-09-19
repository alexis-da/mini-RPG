<?php
require('models/_db_connect.php');
require('models/class.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $name = $_POST['name'];
  if (!empty($name)) {
    addClass($name);
    header("Location: http://localhost/mini-RPG/index.php?page=class");
  }
}

$template = "admin/add_class.php";

