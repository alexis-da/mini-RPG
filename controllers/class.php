<?php

require('models/_db_connect.php');
require('models/class.php');

$classes = fetchClasses();

$template = 'class.php';