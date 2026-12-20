<?php
require __DIR__.'/config.php';
requireAdmin();
$in = json_decode(file_get_contents('php://input'), true) ?? [];
$id = (int)($in['id'] ?? 0);
if (!$id) jsonResponse(['success'=>false],400);
getPDO()->prepare("DELETE FROM enquiries WHERE id=?")->execute([$id]);
jsonResponse(['success'=>true]);