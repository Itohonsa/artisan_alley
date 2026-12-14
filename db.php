<?php
$host = "localhost";
$dbname = "artisan_alley";
$username = "root";
$password = "";


$installFlag = __DIR__ . "/db_initialized";
try {
    $pdo = new PDO("mysql:host=$host",$username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    if (!file_exists($installFlag)) {
        $stmt = $pdo -> query("SHOW DATABASES LIKE '$dbname'");
        $dbExists = $stmt -> rowCount() > 0;

        if (!$dbExists) {
            $pdo -> exec("CREATE DATABASE `$dbname`");
        }
        $pdo ->exec("USE `$dbname`");

        if ($dbExists) {
            $tables = $pdo -> query("SHOW TABLES") ->fetchAll(PDO::FETCH_COLUMN);

            foreach ($tables as $table) {
                $pdo -> exec("DROP TABLE `$table`");
            }
        }

        $sql = file_get_contents(__DIR__ . "/__sql_files/create_table.sql");
        $pdo -> exec($sql);

        file_put_contents($installFlag, "initialized");
    }else{
        $pdo -> exec("USE `$dbname`");
    }
}catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>