<?php
require __DIR__.'/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['success'=>false,'message'=>'Method not allowed'],405);

$in = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$name = trim($in['name'] ?? '');
$phone = trim($in['phone'] ?? '');
$email = trim($in['email'] ?? '');
$program = trim($in['program'] ?? '');
$message = trim($in['message'] ?? '');

if (!$name || !$phone || !$email || !$program) jsonResponse(['success'=>false,'message'=>'All fields required'],400);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(['success'=>false,'message'=>'Invalid email'],400);
if (!preg_match('/^[0-9+\-\s]{8,15}$/', $phone)) jsonResponse(['success'=>false,'message'=>'Invalid phone'],400);

try {
  $pdo = getPDO();
  $stmt = $pdo->prepare("INSERT INTO enquiries (name, phone, email, program, message, ip) VALUES (?,?,?,?,?,?)");
  $stmt->execute([$name,$phone,$email,$program,$message,$_SERVER['REMOTE_ADDR'] ?? null]);
  jsonResponse(['success'=>true,'message'=>'Enquiry submitted','id'=>$pdo->lastInsertId()]);
} catch (Exception $e) {
  jsonResponse(['success'=>false,'message'=>'Server error'],500);
}