<?php
define('ROOT_PATH', __DIR__);
define('ROOT_URL',  '');
require_once ROOT_PATH.'/config/bootstrap.php';

if (logged()) redirect('/pages/'.myRole().'/dashboard.php');
redirect('/home.php');
