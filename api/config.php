<?php
// Database configuration — Hostinger me ye details hPanel se milegi
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_aethel');
define('DB_USER', 'u123456789_aethel');
define('DB_PASS', 'YOUR_DB_PASSWORD');
define('ADMIN_SESSION_KEY', 'aethel_admin_auth');

session_start();

function getPDO() {
  static $pdo = null;
  if ($pdo === null) {
    try {
      $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
      );
    } catch (PDOException $e) {
      http_response_code(500);
      echo json_encode(['success'=>false,'message'=>'Database connection failed']);
      exit;
    }
  }
  return $pdo;
}

function jsonResponse($data, $code=200) {
  http_response_code($code);
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}

function isAdmin() {
  return !empty($_SESSION[ADMIN_SESSION_KEY]);
}

function requireAdmin() {
  if (!isAdmin()) jsonResponse(['success'=>false,'message'=>'Unauthorized'], 401);
}

// CORS for local testing (production me remove kar sakte ho)
header('Access-Control-Allow-Origin: ' . ($_SERVER['HTTP_ORIGIN'] ?? '*'));
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;