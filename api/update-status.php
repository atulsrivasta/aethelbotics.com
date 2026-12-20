<?php
require __DIR__.'/config.php';
requireAdmin();
$in = json_decode(file_get_contents('php://input'), true) ?? [];
$id = (int)($in['id'] ?? 0);
$status = $in['status'] ?? '';
if (!in_array($status, ['new','contacted','closed'])) jsonResponse(['success'=>false,'message'=>'Bad status'],400);
$pdo = getPDO();
$pdo->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([$status,$id]);
jsonResponse(['success'=>true]);