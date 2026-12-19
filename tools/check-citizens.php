<?php
$s = include __DIR__.'/../application/config/secrets.php';
$db = new mysqli('localhost', $s['db_user'] ?? 'root', $s['db_pass'] ?? '', 'sukamulya');
$rows = $db->query('SELECT id,username,display_name,is_active FROM citizens ORDER BY id');
while ($row = $rows->fetch_assoc()) echo implode('|', $row).PHP_EOL;
