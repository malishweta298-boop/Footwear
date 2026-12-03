<?php

$db = new PDO('sqlite:database/database.sqlite');

$sql = "SELECT name FROM sqlite_master
        WHERE type = 'table'
        AND name NOT LIKE 'sqlite_%'
        ORDER BY name";

foreach ($db->query($sql) as $row) {
    $table = $row['name'];
    $count = $db->query('SELECT COUNT(*) FROM "'.$table.'"')->fetchColumn();

    echo $table.' : '.$count." records\n";
}
