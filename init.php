<?php
$pdo = new PDO('sqlite:data.db');
$sql = file_get_contents('sql/01-post.sql');
$pdo->exec($sql);
echo "Tables created successfully!";