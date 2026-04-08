<?php
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__));
if (!defined('ROOT_URL'))  define('ROOT_URL',  '');

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once ROOT_PATH.'/config/database.php';
require_once ROOT_PATH.'/config/auth.php';
