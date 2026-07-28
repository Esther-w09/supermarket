<?php
define('DB_TYPE', 'mysql');

if (DB_TYPE === 'mysql') {
    require 'db_mysql.php';
    class Database extends MySQLDatabase {}
} else {
    require 'db.php';
}
?>