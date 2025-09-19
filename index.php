<?php
if (!empty($_GET['page'])) {
  require('controllers/' . $_GET['page'] . '.php');
} else {
  require('controllers/class.php');
}

require('views/layout.php');