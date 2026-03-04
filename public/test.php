<?php
use Config\Database;

$db = Database::connect('default');
echo get_class($db);