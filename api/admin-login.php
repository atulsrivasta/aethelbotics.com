<?php
require __DIR__.'/config.php';

if (($_GET['action'] ?? '') === 'logout') {
  unset($_SESSION[ADMIN_SESSION_KEY]);
  jsonResponse(['success'=>true]);
}

$in = json_decode(file_get_contents('php://input'), true) ?? [];
$u = trim($in['username'] ?? '');
$p = $in['password'] ?? '';

if (!$u || !$p) jsonResponse(['success'=>false,'message'=>'Missing credentials'],400);

$pdo = getPDO();
$stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->execute([$u]);
$admin = $stmt->fetch();

if ($admin && password_verify($p, $admin['password_hash'])) {
  $_SESSION[ADMIN_SESSION_KEY] = $admin['id'];
  jsonResponse(['success'=>true,'user'=>$admin['username']]);
}
jsonResponse(['success'=>false,'message'=>'Invalid credentials'],401);