<?php
require __DIR__.'/config.php';
requireAdmin();
$pdo = getPDO();
$rows = $pdo->query("SELECT * FROM enquiries ORDER BY created_at DESC")->fetchAll();
jsonResponse(['success'=>true,'data'=>$rows]);