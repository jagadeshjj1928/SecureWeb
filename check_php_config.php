<?php
header('Content-Type: text/plain');

echo "PHP Version: " . PHP_VERSION . PHP_EOL;
echo "Loaded Configuration File: " . php_ini_loaded_file();
?>