<?php
// ==================================================
// AETHELBOTICS — Single API file
// Sab actions ek hi file me: submit, login, get, update, delete
// ==================================================

// ⚠️ EDIT THESE 4 LINES WITH YOUR HOSTINGER DB DETAILS ⚠️
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_aethel');
define('DB_USER', 'u123456789_aethel');
define('DB_PASS', 'YOUR_DB_PASSWORD');

// ==================================================
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

function pdo(){
  static $p = null;
  if(!$p){
    try{
      $p = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]);
    } catch(PDOException $e){
      http_response_code(500);
      echo json_encode(['success'=>false,'message'=>'DB connection failed']);
      exit;
    }
  }
  return $p;
}

function out($data, $code=200){
  http_response_code($code);
  echo json_encode($data);
  exit;
}

function input(){
  $raw = file_get_contents('php://input');
  $j = json_decode($raw, true);
  return $j ?: $_POST;
}

function isAdmin(){
  return !empty($_SESSION['aethel_admin']);
}

function requireAdmin(){
  if(!isAdmin()) out(['success'=>false,'message'=>'Unauthorized'], 401);
}

$action = $_GET['action'] ?? '';

switch($action){

  // ---------- SUBMIT ENQUIRY (public) ----------
  case 'submit':
    if($_SERVER['REQUEST_METHOD'] !== 'POST') out(['success'=>false,'message'=>'POST only'],405);
    $in = input();
    $name = trim($in['name'] ?? '');
    $phone = trim($in['phone'] ?? '');
    $email = trim($in['email'] ?? '');
    $program = trim($in['program'] ?? '');
    $message = trim($in['message'] ?? '');

    if(!$name || !$phone || !$email || !$program) out(['success'=>false,'message'=>'All fields required'],400);
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) out(['success'=>false,'message'=>'Invalid email'],400);
    if(!preg_match('/^[0-9+\-\s]{8,15}$/', $phone)) out(['success'=>false,'message'=>'Invalid phone'],400);

    try{
      $stmt = pdo()->prepare("INSERT INTO enquiries (name, phone, email, program, message, ip) VALUES (?,?,?,?,?,?)");
      $stmt->execute([$name,$phone,$email,$program,$message,$_SERVER['REMOTE_ADDR'] ?? null]);
      out(['success'=>true,'message'=>'Enquiry submitted','id'=>pdo()->lastInsertId()]);
    }catch(Exception $e){
      out(['success'=>false,'message'=>'Server error: '.$e->getMessage()],500);
    }

  // ---------- LOGIN ----------
  case 'login':
    $in = input();
    $u = trim($in['username'] ?? '');
    $p = $in['password'] ?? '';
    if(!$u || !$p) out(['success'=>false,'message'=>'Missing credentials'],400);
    $stmt = pdo()->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$u]);
    $admin = $stmt->fetch();
    if($admin && password_verify($p, $admin['password_hash'])){
      $_SESSION['aethel_admin'] = $admin['id'];
      out(['success'=>true,'user'=>$admin['username']]);
    }
    out(['success'=>false,'message'=>'Invalid credentials'],401);

  // ---------- LOGOUT ----------
  case 'logout':
    unset($_SESSION['aethel_admin']);
    out(['success'=>true]);

  // ---------- GET ENQUIRIES ----------
  case 'get-enquiries':
    requireAdmin();
    $rows = pdo()->query("SELECT * FROM enquiries ORDER BY created_at DESC")->fetchAll();
    out(['success'=>true,'data'=>$rows]);

  // ---------- UPDATE STATUS ----------
  case 'update-status':
    requireAdmin();
    $in = input();
    $id = (int)($in['id'] ?? 0);
    $s = $in['status'] ?? '';
    if(!in_array($s, ['new','contacted','closed'])) out(['success'=>false,'message'=>'Bad status'],400);
    pdo()->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([$s,$id]);
    out(['success'=>true]);

  // ---------- DELETE ----------
  case 'delete':
    requireAdmin();
    $in = input();
    $id = (int)($in['id'] ?? 0);
    if(!$id) out(['success'=>false],400);
    pdo()->prepare("DELETE FROM enquiries WHERE id=?")->execute([$id]);
    out(['success'=>true]);

  default:
    out(['success'=>false,'message'=>'Unknown action'],400);
}
