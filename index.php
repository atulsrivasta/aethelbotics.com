<?php
// ============================================================
// AETHELBOTICS — Single File App
// HTML + CSS + JS + PHP + MySQL — SAB ISME
// ============================================================

// ⚠️ STEP 1: Ye 4 lines apne Hostinger DB details se replace karo ⚠️
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_aethel');
define('DB_USER', 'u123456789_aethel');
define('DB_PASS', 'YOUR_DB_PASSWORD');

// ============ BACKEND LOGIC ============
session_start();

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
      header('Content-Type: application/json');
      echo json_encode(['success'=>false,'message'=>'DB connection failed']);
      exit;
    }
  }
  return $p;
}

function out($data, $code=200){
  http_response_code($code);
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}

function input(){
  $raw = file_get_contents('php://input');
  $j = json_decode($raw, true);
  return $j ?: $_POST;
}

function isAdmin(){ return !empty($_SESSION['aethel_admin']); }

function ensureTables(){
  $p = pdo();
  $p->exec("CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(160) NOT NULL,
    program VARCHAR(120) NOT NULL,
    message TEXT,
    status ENUM('new','contacted','closed') DEFAULT 'new',
    ip VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
  )");
  $p->exec("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");
  $count = $p->query("SELECT COUNT(*) FROM admins")->fetchColumn();
  if($count == 0){
    $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    $stmt = $p->prepare("INSERT INTO admins (username, password_hash) VALUES (?,?)");
    $stmt->execute(['admin', $hash]);
  }
}

$action = $_GET['action'] ?? '';
if($action !== ''){
  ensureTables();
  switch($action){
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
      $stmt = pdo()->prepare("INSERT INTO enquiries (name, phone, email, program, message, ip) VALUES (?,?,?,?,?,?)");
      $stmt->execute([$name,$phone,$email,$program,$message,$_SERVER['REMOTE_ADDR'] ?? null]);
      out(['success'=>true,'message'=>'Enquiry submitted','id'=>pdo()->lastInsertId()]);

    case 'login':
      $in = input();
      $u = trim($in['username'] ?? '');
      $pw = $in['password'] ?? '';
      if(!$u || !$pw) out(['success'=>false,'message'=>'Missing credentials'],400);
      $stmt = pdo()->prepare("SELECT * FROM admins WHERE username=?");
      $stmt->execute([$u]);
      $admin = $stmt->fetch();
      if($admin && password_verify($pw, $admin['password_hash'])){
        $_SESSION['aethel_admin'] = $admin['id'];
        out(['success'=>true,'user'=>$admin['username']]);
      }
      out(['success'=>false,'message'=>'Invalid credentials'],401);

    case 'logout':
      unset($_SESSION['aethel_admin']);
      out(['success'=>true]);

    case 'get-enquiries':
      if(!isAdmin()) out(['success'=>false,'message'=>'Unauthorized'],401);
      $rows = pdo()->query("SELECT * FROM enquiries ORDER BY created_at DESC")->fetchAll();
      out(['success'=>true,'data'=>$rows]);

    case 'update-status':
      if(!isAdmin()) out(['success'=>false,'message'=>'Unauthorized'],401);
      $in = input();
      $id = (int)($in['id'] ?? 0);
      $s = $in['status'] ?? '';
      if(!in_array($s, ['new','contacted','closed'])) out(['success'=>false,'message'=>'Bad status'],400);
      pdo()->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([$s,$id]);
      out(['success'=>true]);

    case 'delete':
      if(!isAdmin()) out(['success'=>false,'message'=>'Unauthorized'],401);
      $in = input();
      $id = (int)($in['id'] ?? 0);
      if(!$id) out(['success'=>false],400);
      pdo()->prepare("DELETE FROM enquiries WHERE id=?")->execute([$id]);
      out(['success'=>true]);

    default:
      out(['success'=>false,'message'=>'Unknown action'],400);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Aethelbotics — Robotics, STEAM, Kits & STEM Lab for Schools</title>
<meta name="description" content="Aethelbotics — Robotics & STEAM learning for Class 1-12, BTech, BCA, MCA. Kits, Final Year Projects & STEM Lab setup in schools at just ₹2 Lakhs.">
<meta name="theme-color" content="#04050d">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#04050d;--surface:rgba(255,255,255,.05);--surface2:rgba(255,255,255,.09);
  --border:rgba(255,255,255,.1);--txt:#e9edf7;--muted:#8b93ab;
  --cyan:#00e5ff;--violet:#a855f7;--pink:#ff2e93;--green:#22e6a6;--gold:#ffc93c;--red:#ff4d6d;
  --grad:linear-gradient(135deg,#00e5ff 0%,#a855f7 55%,#ff2e93 100%);
  --grad-soft:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15),rgba(255,46,147,.12));
  --shadow:0 20px 60px -20px rgba(0,0,0,.85);--radius:20px;
  --font:'Outfit',system-ui,sans-serif;--display:'Space Grotesk','Outfit',sans-serif;
}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:var(--font);background:var(--bg);color:var(--txt);line-height:1.65;overflow-x:hidden;-webkit-font-smoothing:antialiased;min-height:100vh}
img,svg{max-width:100%;display:block}
a{text-decoration:none;color:inherit}
button,input,select,textarea{font:inherit;color:inherit;outline:none;border:none;background:none}
ul{list-style:none}
::selection{background:var(--violet);color:#fff}
::-webkit-scrollbar{width:10px;height:10px}
::-webkit-scrollbar-track{background:#06070f}
::-webkit-scrollbar-thumb{background:linear-gradient(#00e5ff,#a855f7);border-radius:20px;border:2px solid #06070f}

.container{width:min(1180px,92%);margin:0 auto}
.center{text-align:center}
h1,h2,h3,h4{font-family:var(--display);line-height:1.15;letter-spacing:-.02em;font-weight:700}
.grad-txt{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.shimmer{background:linear-gradient(90deg,#00e5ff 0%,#a855f7 25%,#ff2e93 50%,#a855f7 75%,#00e5ff 100%);background-size:200% 100%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:shimmerMove 4s linear infinite}
@keyframes shimmerMove{to{background-position:-200% 0}}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:.78rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--cyan);padding:8px 16px;border-radius:40px;background:rgba(0,229,255,.07);border:1px solid rgba(0,229,255,.22);margin-bottom:18px}
.eyebrow::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--cyan);box-shadow:0 0 12px var(--cyan);animation:blink 1.5s infinite}
.section-title{font-size:clamp(1.8rem,4vw,2.8rem);margin-bottom:14px}
.section-sub{color:var(--muted);max-width:640px;margin:0 auto;font-size:1.02rem}
section{padding:90px 0;position:relative}
@keyframes blink{50%{opacity:0}}

.page-loader{position:fixed;inset:0;z-index:99999;background:#04050d;display:grid;place-items:center;transition:opacity .5s,visibility .5s}
.page-loader.hide{opacity:0;visibility:hidden}
.loader-ring{width:60px;height:60px;border:3px solid rgba(0,229,255,.15);border-top-color:#00e5ff;border-radius:50%;animation:spinLoader .8s linear infinite}
@keyframes spinLoader{to{transform:rotate(360deg)}}

.scroll-progress{position:fixed;top:0;left:0;height:3px;width:0%;background:var(--grad);z-index:9999;box-shadow:0 0 15px rgba(0,229,255,.7);transition:width .1s linear}
.cursor-glow{position:fixed;width:400px;height:400px;border-radius:50%;pointer-events:none;z-index:1;opacity:0;background:radial-gradient(circle,rgba(0,229,255,.12),rgba(168,85,247,.06) 40%,transparent 70%);transform:translate(-50%,-50%);transition:opacity .3s;mix-blend-mode:screen}
@media(max-width:820px){.cursor-glow{display:none}}

.bg-fx{position:fixed;inset:0;z-index:-2;overflow:hidden;pointer-events:none}
.bg-fx .grid{position:absolute;inset:-2px;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(ellipse 90% 60% at 50% 0%,#000 30%,transparent 85%);-webkit-mask-image:radial-gradient(ellipse 90% 60% at 50% 0%,#000 30%,transparent 85%)}
.blob{position:absolute;border-radius:50%;filter:blur(110px);opacity:.5;animation:floatBlob 18s ease-in-out infinite}
.blob.b1{width:520px;height:520px;background:#0b6cff;top:-180px;left:-140px}
.blob.b2{width:460px;height:460px;background:#a855f7;top:18%;right:-160px;animation-delay:-6s}
.blob.b3{width:420px;height:420px;background:#ff2e93;bottom:-160px;left:40%;animation-delay:-12s}
@keyframes floatBlob{0%,100%{transform:translate(0,0) scale(1)}33%{transform:translate(30px,-40px) scale(1.08)}66%{transform:translate(-25px,25px) scale(.95)}}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:14px 30px;border-radius:50px;font-weight:600;font-size:.98rem;cursor:pointer;transition:all .3s cubic-bezier(.2,.8,.2,1);white-space:nowrap;border:1px solid transparent;position:relative;overflow:hidden}
.btn-grad{background:var(--grad);color:#fff;box-shadow:0 12px 35px -10px rgba(0,229,255,.55)}
.btn-grad:hover{transform:translateY(-3px);box-shadow:0 20px 45px -10px rgba(168,85,247,.65)}
.btn-ghost{background:rgba(255,255,255,.04);border-color:var(--border);color:var(--txt)}
.btn-ghost:hover{background:rgba(255,255,255,.09);border-color:rgba(0,229,255,.4);transform:translateY(-3px)}
.btn-sm{padding:10px 22px;font-size:.88rem}
.btn-block{width:100%}
.btn .ripple{position:absolute;border-radius:50%;transform:scale(0);background:rgba(255,255,255,.35);pointer-events:none;animation:rippleAnim .6s ease-out}
@keyframes rippleAnim{to{transform:scale(4);opacity:0}}
.btn-loader{display:none;width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spinLoader .7s linear infinite}
.btn.loading .btn-label{display:none}
.btn.loading .btn-loader{display:block}
.btn.loading{pointer-events:none;opacity:.85}

.nav{position:fixed;top:0;left:0;right:0;z-index:1000;padding:14px 0;transition:all .4s;background:rgba(4,5,13,.55);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border-bottom:1px solid transparent}
.nav.scrolled{background:rgba(4,5,13,.88);border-bottom-color:var(--border);padding:10px 0}
.nav-inner{display:flex;align-items:center;justify-content:space-between;gap:20px}
.logo{display:flex;align-items:center;gap:11px;font-family:var(--display);font-size:1.25rem;font-weight:700}
.logo-mark{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.95rem;font-weight:800;box-shadow:0 0 25px rgba(0,229,255,.4);animation:logoPulse 3s ease-in-out infinite}
@keyframes logoPulse{0%,100%{box-shadow:0 0 25px rgba(0,229,255,.4)}50%{box-shadow:0 0 40px rgba(168,85,247,.6)}}
.logo-txt em{font-style:normal;color:var(--cyan)}
.menu{display:flex;align-items:center;gap:6px}
.menu a{padding:9px 16px;border-radius:40px;font-size:.92rem;font-weight:500;color:var(--muted);transition:all .25s}
.menu a:hover,.menu a.active{color:var(--txt);background:rgba(255,255,255,.06)}
.nav-actions{display:flex;align-items:center;gap:10px}
.admin-btn{width:42px;height:42px;border-radius:12px;cursor:pointer;position:relative;background:rgba(0,229,255,.08);border:1px solid rgba(0,229,255,.3);color:var(--cyan);display:grid;place-items:center;font-size:1.1rem;transition:all .3s}
.admin-btn:hover{background:rgba(0,229,255,.18);transform:translateY(-2px)}
.admin-badge{position:absolute;top:-6px;right:-6px;min-width:20px;height:20px;padding:0 5px;background:var(--pink);color:#fff;border-radius:30px;font-size:.68rem;font-weight:800;display:grid;place-items:center;border:2px solid var(--bg)}
.admin-badge.hidden{display:none}
.burger{display:none;flex-direction:column;gap:5px;padding:10px;cursor:pointer;border-radius:12px;background:rgba(255,255,255,.05);border:1px solid var(--border)}
.burger span{width:22px;height:2px;background:var(--txt);border-radius:3px;transition:.3s}
.burger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.burger.open span:nth-child(2){opacity:0}
.burger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.menu-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:998;opacity:0;pointer-events:none;transition:.3s}
.menu-backdrop.show{opacity:1;pointer-events:auto}

.hero{padding:170px 0 90px;position:relative;overflow:hidden}
#heroCanvas{position:absolute;inset:0;width:100%;height:100%;opacity:.55;z-index:0}
.hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:60px;align-items:center;position:relative;z-index:2}
.hero-copy h1{font-size:clamp(2.2rem,5.5vw,3.9rem);margin-bottom:22px}
.hero-copy .lead{font-size:clamp(1rem,1.6vw,1.15rem);color:var(--muted);margin-bottom:24px;max-width:560px}
.hero-copy .lead b{color:var(--txt);font-weight:600}
.typed-line{font-family:var(--display);font-size:clamp(1rem,2vw,1.3rem);font-weight:600;color:var(--cyan);margin-bottom:30px;min-height:1.6em}
.typed-line .cur{display:inline-block;width:2px;height:1.1em;background:var(--cyan);margin-left:3px;vertical-align:-.15em;animation:blink 1s step-end infinite}
.hero-btns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:40px}
.hero-trust{display:flex;gap:36px;flex-wrap:wrap}
.hero-trust div{display:flex;flex-direction:column}
.hero-trust b{font-family:var(--display);font-size:1.55rem;color:var(--txt)}
.hero-trust span{font-size:.82rem;color:var(--muted)}
.hero-visual{position:relative;height:420px;display:grid;place-items:center}
.ring{position:absolute;border-radius:50%;border:1px solid rgba(0,229,255,.12);animation:spinRing 30s linear infinite}
.ring.r1{width:340px;height:340px}
.ring.r2{width:270px;height:270px;border-color:rgba(168,85,247,.15);animation-duration:22s;animation-direction:reverse}
.ring.r3{width:200px;height:200px;border-color:rgba(255,46,147,.15);animation-duration:16s}
@keyframes spinRing{to{transform:rotate(360deg)}}
.hero-card{position:relative;z-index:3;width:min(280px,90%);background:rgba(10,12,24,.8);backdrop-filter:blur(20px);border:1px solid var(--border);border-radius:26px;padding:28px 24px;text-align:center;box-shadow:var(--shadow);animation:heroCardPulse 4s ease-in-out infinite}
@keyframes heroCardPulse{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
.hero-card .chip{width:54px;height:54px;margin:0 auto 16px;border-radius:16px;display:grid;place-items:center;font-size:1.5rem;background:var(--grad-soft);border:1px solid rgba(0,229,255,.3);color:var(--cyan)}
.hero-card h4{font-size:1.2rem;margin-bottom:6px}
.hero-card p{font-size:.88rem;color:var(--muted)}

.reveal{opacity:0;transform:translateY(28px);transition:opacity .8s cubic-bezier(.2,.8,.2,1),transform .8s cubic-bezier(.2,.8,.2,1)}
.reveal.in{opacity:1;transform:translateY(0)}
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}.d5{transition-delay:.5s}
.tilt-card{transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.8,.2,1),border-color .35s,background .35s,box-shadow .35s;will-change:transform}

.stats-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;padding:40px 34px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.65),rgba(10,12,24,.55));border:1px solid var(--border);backdrop-filter:blur(10px);position:relative;overflow:hidden}
.stats-strip::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 15% 20%,rgba(0,229,255,.12),transparent 45%),radial-gradient(circle at 85% 80%,rgba(168,85,247,.12),transparent 45%);pointer-events:none}
.stat{text-align:center;position:relative;padding:8px 6px}
.stat+.stat::before{content:'';position:absolute;left:-10px;top:20%;bottom:20%;width:1px;background:linear-gradient(180deg,transparent,rgba(255,255,255,.12),transparent)}
.stat b{display:block;font-family:var(--display);font-size:clamp(1.7rem,3vw,2.4rem);font-weight:700;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1.1;margin-bottom:4px}
.stat span{font-size:.85rem;color:var(--muted)}

/* ============ FOUNDER SECTION ============ */
.founders-grid{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:40px;max-width:900px;margin-left:auto;margin-right:auto}
.founder-card{position:relative;padding:36px 30px 30px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.7),rgba(10,12,24,.6));border:1px solid var(--border);backdrop-filter:blur(14px);text-align:center;transition:all .4s cubic-bezier(.2,.8,.2,1);overflow:hidden;isolation:isolate}
.founder-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:var(--grad);opacity:.8;z-index:2}
.founder-card:hover{transform:translateY(-10px);border-color:rgba(0,229,255,.4);box-shadow:0 30px 70px -30px rgba(0,229,255,.5)}
.founder-card.cofounder::before{background:linear-gradient(90deg,#a855f7,#ff2e93,#ffc93c)}
.founder-card.cofounder:hover{border-color:rgba(168,85,247,.5);box-shadow:0 30px 70px -30px rgba(168,85,247,.5)}
.founder-glow{position:absolute;top:-50%;right:-50%;width:240px;height:240px;background:radial-gradient(circle,rgba(0,229,255,.22),transparent 70%);border-radius:50%;opacity:0;transition:opacity .5s;z-index:0;pointer-events:none}
.founder-card:hover .founder-glow{opacity:1}
.founder-card.cofounder .founder-glow{background:radial-gradient(circle,rgba(168,85,247,.25),transparent 70%)}

.founder-img-wrap{position:relative;width:150px;height:150px;margin:0 auto 22px;border-radius:50%;padding:4px;background:var(--grad);z-index:1;transition:transform .4s}
.founder-card:hover .founder-img-wrap{transform:scale(1.05) rotate(-3deg)}
.founder-card.cofounder .founder-img-wrap{background:linear-gradient(135deg,#a855f7,#ff2e93,#ffc93c)}
.founder-img{width:100%;height:100%;border-radius:50%;object-fit:cover;background:rgba(10,12,24,.9);display:block}
.founder-img-fallback{width:100%;height:100%;border-radius:50%;display:grid;place-items:center;font-size:3.5rem;background:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15));color:var(--cyan)}
.founder-badge{position:absolute;bottom:0;right:0;width:42px;height:42px;border-radius:50%;display:grid;place-items:center;font-size:1.1rem;background:var(--grad);color:#fff;border:3px solid #0a0c18;box-shadow:0 4px 12px rgba(0,229,255,.5);z-index:2}
.founder-card.cofounder .founder-badge{background:linear-gradient(135deg,#a855f7,#ff2e93)}

.founder-role{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--cyan);background:rgba(0,229,255,.1);border:1px solid rgba(0,229,255,.3);padding:5px 14px;border-radius:40px;margin-bottom:12px;position:relative;z-index:1}
.founder-card.cofounder .founder-role{color:var(--violet);background:rgba(168,85,247,.1);border-color:rgba(168,85,247,.3)}
.founder-card h3{font-size:1.5rem;margin-bottom:6px;position:relative;z-index:1;color:#fff}
.founder-bio{font-size:.9rem;color:var(--muted);line-height:1.7;margin:14px 0 20px;position:relative;z-index:1}
.founder-socials{display:flex;justify-content:center;gap:10px;position:relative;z-index:1}
.founder-socials a{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--muted);transition:all .3s;font-size:1rem}
.founder-socials a:hover{transform:translateY(-3px) scale(1.05);color:#fff}
.founder-socials a.fb:hover{background:#1877f2;border-color:#1877f2}
.founder-socials a.ig:hover{background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-color:transparent}
.founder-socials a.yt:hover{background:#ff0000;border-color:#ff0000}
.founder-socials a.li:hover{background:#0a66c2;border-color:#0a66c2}

/* ============ SOCIAL SECTION (footer + contact) ============ */
.social-links{display:flex;gap:12px;flex-wrap:wrap}
.social-links a{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:var(--surface);border:1px solid var(--border);transition:all .3s;font-size:1.15rem;color:var(--muted)}
.social-links a:hover{transform:translateY(-4px) scale(1.05);color:#fff}
.social-links a.fb:hover{background:#1877f2;border-color:#1877f2}
.social-links a.ig:hover{background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-color:transparent}
.social-links a.yt:hover{background:#ff0000;border-color:#ff0000}
.social-links a.li:hover{background:#0a66c2;border-color:#0a66c2}
.social-links a.wa:hover{background:#25d366;border-color:#25d366}

.grid-3{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:22px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:30px 26px;transition:all .35s cubic-bezier(.2,.8,.2,1);position:relative;overflow:hidden}
.card:hover{transform:translateY(-8px);border-color:rgba(0,229,255,.3);background:var(--surface2);box-shadow:0 24px 50px -24px rgba(0,0,0,.9)}
.card .icon-wrap{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;font-size:1.4rem;margin-bottom:18px;color:var(--cyan);background:var(--grad-soft);border:1px solid rgba(0,229,255,.22);transition:transform .4s}
.card:hover .icon-wrap{transform:rotate(-8deg) scale(1.1)}
.card h3{font-size:1.15rem;margin-bottom:10px}
.card p{font-size:.93rem;color:var(--muted)}
.program-card .tag{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--violet);background:rgba(168,85,247,.1);border:1px solid rgba(168,85,247,.25);padding:4px 12px;border-radius:40px;margin-bottom:14px}

.kits-wrapper{display:flex;flex-direction:column;gap:80px;margin-top:40px}
.kit-showcase{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center}
.kit-showcase-reverse{direction:rtl}
.kit-showcase-reverse>*{direction:ltr}
.kit-image-wrapper{position:relative;padding:40px;border-radius:30px;background:linear-gradient(135deg,rgba(0,229,255,.08),rgba(168,85,247,.08));border:1px solid rgba(0,229,255,.2);transition:transform .5s cubic-bezier(.2,.8,.2,1);min-height:260px;display:grid;place-items:center}
.kit-image-wrapper-alt{background:linear-gradient(135deg,rgba(168,85,247,.08),rgba(255,46,147,.08));border-color:rgba(168,85,247,.2)}
.kit-image-wrapper:hover{transform:translateY(-10px) scale(1.02)}
.kit-image-glow{position:absolute;inset:-30px;background:radial-gradient(circle,rgba(0,229,255,.25),transparent 65%);border-radius:50%;filter:blur(60px);z-index:-1;animation:pulseGlow 4s ease-in-out infinite}
.kit-image-glow.glow-violet{background:radial-gradient(circle,rgba(168,85,247,.3),transparent 65%)}
@keyframes pulseGlow{0%,100%{opacity:.6}50%{opacity:1}}
.kit-float-badge{position:absolute;display:flex;align-items:center;gap:6px;padding:8px 14px;border-radius:40px;font-size:.78rem;font-weight:600;background:rgba(10,12,24,.92);backdrop-filter:blur(10px);border:1px solid var(--border);color:var(--txt);animation:badgeFloat 4s ease-in-out infinite;z-index:5;white-space:nowrap}
.kit-float-badge.badge-cyan{border-color:rgba(0,229,255,.4);color:var(--cyan);top:5%;right:-10px}
.kit-float-badge.badge-violet{border-color:rgba(168,85,247,.4);color:var(--violet);bottom:15%;left:-15px;animation-delay:-1.5s}
@keyframes badgeFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
.kit-content-side h3{font-size:clamp(1.6rem,3vw,2.2rem);margin:10px 0 16px;color:#fff}
.kit-content-side>p{font-size:1rem;color:var(--muted);line-height:1.7;margin-bottom:24px}
.kit-badge-tag{display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--cyan);background:rgba(0,229,255,.1);border:1px solid rgba(0,229,255,.3);padding:6px 16px;border-radius:40px}
.kit-badge-tag.kit-tag-alt{color:var(--violet);background:rgba(168,85,247,.1);border-color:rgba(168,85,247,.3)}
.kit-highlights-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:26px}
.kit-highlight-item{display:flex;align-items:center;gap:10px;padding:12px 16px;background:rgba(255,255,255,.03);border:1px solid var(--border);border-radius:12px;font-size:.85rem;color:var(--txt);font-weight:500;transition:all .3s}
.kit-highlight-item:hover{border-color:rgba(0,229,255,.4);background:rgba(0,229,255,.06);transform:translateY(-3px)}
.kit-detail-actions{display:flex;gap:14px;flex-wrap:wrap}

.stem-packages{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:30px}
.stem-package-card{position:relative;padding:42px 34px 36px;border-radius:26px;background:linear-gradient(160deg,rgba(20,25,50,.7),rgba(10,12,24,.6));border:1px solid var(--border);backdrop-filter:blur(14px);transition:all .4s cubic-bezier(.2,.8,.2,1);display:flex;flex-direction:column;overflow:hidden}
.stem-package-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#00e5ff,#00a8ff);opacity:.8}
.stem-package-card:hover{transform:translateY(-10px);border-color:rgba(0,229,255,.4);box-shadow:0 30px 70px -30px rgba(0,229,255,.5)}
.stem-package-premium{background:linear-gradient(160deg,rgba(40,20,60,.8),rgba(15,8,30,.7));border-color:rgba(168,85,247,.35)}
.stem-package-premium::before{background:linear-gradient(90deg,#a855f7,#ff2e93,#ffc93c);opacity:1}
.stem-package-premium:hover{border-color:rgba(168,85,247,.6);box-shadow:0 30px 70px -30px rgba(168,85,247,.6)}
.stem-package-badge{position:absolute;top:20px;right:20px;background:rgba(0,229,255,.12);color:var(--cyan);border:1px solid rgba(0,229,255,.35);padding:6px 14px;border-radius:40px;font-size:.72rem;font-weight:700;text-transform:uppercase}
.premium-badge{background:linear-gradient(135deg,rgba(168,85,247,.25),rgba(255,46,147,.2));color:#fff;border-color:rgba(255,46,147,.5)}
.stem-package-icon{width:70px;height:70px;border-radius:20px;display:grid;place-items:center;font-size:1.8rem;margin-bottom:22px;transition:transform .4s}
.stem-package-card:hover .stem-package-icon{transform:rotate(-8deg) scale(1.1)}
.sp-basic{background:linear-gradient(135deg,rgba(0,229,255,.2),rgba(0,229,255,.06));border:1px solid rgba(0,229,255,.35);color:var(--cyan)}
.sp-premium{background:linear-gradient(135deg,rgba(168,85,247,.25),rgba(255,46,147,.15));border:1px solid rgba(168,85,247,.5);color:var(--pink)}
.stem-package-card h3{font-size:1.6rem;margin-bottom:12px;color:#fff}
.stem-package-desc{color:var(--muted);font-size:.95rem;line-height:1.7;margin-bottom:24px}
.stem-package-price{display:flex;align-items:baseline;gap:4px;font-family:var(--display);margin-bottom:4px}
.price-currency{font-size:1.5rem;color:var(--muted);font-weight:600}
.price-amount{font-size:clamp(2.2rem,4vw,2.8rem);font-weight:800;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
.stem-package-premium .price-amount{background:linear-gradient(135deg,#a855f7,#ff2e93,#ffc93c);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.price-note{font-size:.82rem;color:var(--muted);margin-bottom:26px}
.stem-package-features{display:flex;flex-direction:column;gap:12px;margin-bottom:30px;flex-grow:1}
.stem-package-features li{display:flex;gap:12px;align-items:flex-start;font-size:.92rem;color:var(--txt);line-height:1.5}
.stem-package-features .check{width:22px;height:22px;border-radius:50%;flex-shrink:0;display:grid;place-items:center;font-size:.7rem;color:#fff;font-weight:800;background:linear-gradient(135deg,#00e5ff,#a855f7)}
.stem-package-premium .stem-package-features .check{background:linear-gradient(135deg,#a855f7,#ff2e93)}

.faq-item{background:var(--surface);border:1px solid var(--border);border-radius:16px;margin-bottom:12px;overflow:hidden}
.faq-item.open{border-color:rgba(0,229,255,.35)}
.faq-q{width:100%;display:flex;justify-content:space-between;align-items:center;padding:20px 24px;cursor:pointer;font-weight:600;text-align:left;font-size:.98rem}
.faq-q .plus{width:28px;height:28px;border-radius:8px;display:grid;place-items:center;background:var(--grad-soft);color:var(--cyan);transition:transform .3s}
.faq-item.open .plus{transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .4s;padding:0 24px;color:var(--muted);font-size:.92rem}
.faq-item.open .faq-a{max-height:300px;padding-bottom:20px}

.contact-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:50px;align-items:start}
.contact-info{display:flex;flex-direction:column;gap:22px}
.contact-item{display:flex;gap:16px;align-items:flex-start}
.contact-item .icon-wrap{width:46px;height:46px;font-size:1.2rem;border-radius:14px;flex-shrink:0;display:grid;place-items:center;background:var(--grad-soft);border:1px solid rgba(0,229,255,.22);color:var(--cyan)}
.contact-item b{display:block;font-size:.95rem;margin-bottom:2px}
.contact-item span{font-size:.88rem;color:var(--muted)}
.contact-item a{color:var(--cyan)}
.contact-item a:hover{color:var(--violet)}
.form-card{background:var(--surface);border:1px solid var(--border);border-radius:26px;padding:34px;backdrop-filter:blur(10px)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
.form-group label{font-size:.82rem;font-weight:600;color:var(--muted)}
.form-group input,.form-group select,.form-group textarea{padding:13px 16px;border-radius:13px;font-size:.93rem;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--txt);transition:all .25s}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(0,229,255,.12)}
.form-group textarea{resize:vertical;min-height:100px}
.form-note{font-size:.78rem;color:var(--muted);margin-top:14px;text-align:center}

footer{border-top:1px solid var(--border);padding:60px 0 30px;background:rgba(0,0,0,.25)}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:40px}
.footer-brand p{font-size:.88rem;color:var(--muted);margin-top:16px;max-width:300px}
.footer-col h5{font-size:.85rem;text-transform:uppercase;letter-spacing:.1em;margin-bottom:16px;color:var(--txt)}
.footer-col ul{display:flex;flex-direction:column;gap:10px}
.footer-col a{font-size:.88rem;color:var(--muted);transition:color .25s}
.footer-col a:hover{color:var(--cyan)}
.footer-bottom{border-top:1px solid var(--border);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;font-size:.82rem;color:var(--muted)}

.chat-fab{position:fixed;bottom:24px;right:24px;z-index:1001;width:60px;height:60px;border-radius:50%;cursor:pointer;background:var(--grad);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 10px 30px -8px rgba(0,229,255,.7);transition:all .3s;animation:fabPulse 2.5s ease-in-out infinite}
.chat-fab:hover{transform:scale(1.1) rotate(6deg)}
.chat-fab .notif{position:absolute;top:-4px;right:-4px;width:20px;height:20px;background:var(--pink);border-radius:50%;font-size:.7rem;font-weight:700;display:grid;place-items:center;color:#fff;border:2px solid var(--bg)}
@keyframes fabPulse{0%,100%{box-shadow:0 10px 30px -8px rgba(0,229,255,.7),0 0 0 0 rgba(0,229,255,.5)}50%{box-shadow:0 10px 30px -8px rgba(168,85,247,.7),0 0 0 14px rgba(168,85,247,0)}}
.chat-window{position:fixed;bottom:96px;right:24px;z-index:1002;width:min(380px,calc(100vw - 40px));height:min(560px,calc(100vh - 140px));background:rgba(8,10,22,.96);backdrop-filter:blur(20px);border:1px solid rgba(0,229,255,.3);border-radius:24px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 30px 80px -20px rgba(0,0,0,.9);opacity:0;transform:translateY(20px) scale(.95);pointer-events:none;transition:all .35s}
.chat-window.open{opacity:1;transform:translateY(0) scale(1);pointer-events:auto}
.chat-head{padding:16px 20px;background:linear-gradient(135deg,rgba(0,229,255,.15),rgba(168,85,247,.15));border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.chat-head .bot-avatar{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.2rem}
.chat-head .bot-info b{font-size:.95rem;display:block}
.chat-head .bot-info span{font-size:.75rem;color:var(--green);display:flex;align-items:center;gap:5px}
.chat-head .bot-info span::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--green);box-shadow:0 0 8px var(--green);animation:blink 2s infinite}
.chat-close{margin-left:auto;cursor:pointer;padding:6px;border-radius:8px;color:var(--muted)}
.chat-close:hover{background:rgba(255,255,255,.08);color:#fff}
.chat-body{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px}
.chat-body::-webkit-scrollbar{width:6px}
.chat-body::-webkit-scrollbar-thumb{background:rgba(0,229,255,.3);border-radius:6px}
.msg{max-width:82%;padding:11px 16px;border-radius:16px;font-size:.9rem;line-height:1.5;animation:msgIn .35s backwards;white-space:pre-line}
@keyframes msgIn{from{opacity:0;transform:translateY(10px)}}
.msg.bot{background:rgba(255,255,255,.06);border:1px solid var(--border);align-self:flex-start;border-bottom-left-radius:4px}
.msg.user{background:var(--grad);color:#fff;align-self:flex-end;border-bottom-right-radius:4px}
.msg.typing{display:flex;gap:4px;align-items:center;padding:14px 18px}
.msg.typing .dot{width:6px;height:6px;border-radius:50%;background:var(--cyan);animation:typing 1.2s infinite}
.msg.typing .dot:nth-child(2){animation-delay:.2s}
.msg.typing .dot:nth-child(3){animation-delay:.4s}
@keyframes typing{0%,60%,100%{opacity:.3;transform:translateY(0)}30%{opacity:1;transform:translateY(-4px)}}
.chat-quick{display:flex;gap:8px;flex-wrap:wrap;padding:0 20px 12px}
.chat-quick button{padding:7px 14px;border-radius:40px;font-size:.78rem;cursor:pointer;background:rgba(0,229,255,.08);border:1px solid rgba(0,229,255,.25);color:var(--cyan);transition:all .25s}
.chat-quick button:hover{background:rgba(0,229,255,.18);transform:translateY(-2px)}
.chat-foot{padding:12px 16px;border-top:1px solid var(--border);display:flex;gap:10px;align-items:center;background:rgba(0,0,0,.3)}
.chat-foot input{flex:1;padding:11px 16px;border-radius:40px;font-size:.9rem;background:rgba(255,255,255,.06);border:1px solid var(--border);color:var(--txt)}
.chat-foot input:focus{border-color:var(--cyan)}
.chat-foot button{width:42px;height:42px;border-radius:50%;cursor:pointer;background:var(--grad);color:#fff;display:grid;place-items:center;transition:.25s;flex-shrink:0}
.chat-foot button:hover{transform:scale(1.08)}

.modal-backdrop{position:fixed;inset:0;z-index:2000;background:rgba(4,5,13,.88);backdrop-filter:blur(16px);display:grid;place-items:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .3s}
.modal-backdrop.open{opacity:1;pointer-events:auto}
.admin-login-modal{position:relative;width:min(440px,100%);background:linear-gradient(160deg,rgba(20,25,50,.95),rgba(8,10,22,.95));border:1px solid rgba(0,229,255,.3);border-radius:28px;padding:48px 38px 38px;text-align:center;box-shadow:0 30px 90px -20px rgba(0,0,0,.95);transform:translateY(20px) scale(.95);transition:transform .35s cubic-bezier(.2,.8,.2,1);overflow:hidden}
.modal-backdrop.open .admin-login-modal{transform:translateY(0) scale(1)}
.admin-login-modal .modal-close{position:absolute;top:16px;right:16px;width:36px;height:36px;border-radius:10px;cursor:pointer;display:grid;place-items:center;color:var(--muted);transition:.25s;z-index:3}
.admin-login-modal .modal-close:hover{background:rgba(255,77,109,.15);color:var(--red);transform:rotate(90deg)}
.login-icon{position:relative;width:76px;height:76px;margin:0 auto 22px;border-radius:22px;display:grid;place-items:center;font-size:2rem;color:#fff;background:var(--grad);box-shadow:0 12px 40px -8px rgba(0,229,255,.7);z-index:2}
.admin-login-modal h3{position:relative;font-size:1.6rem;margin-bottom:8px;z-index:2}
.admin-login-modal>p{position:relative;color:var(--muted);font-size:.95rem;margin-bottom:28px;z-index:2}
.login-field{position:relative;margin-bottom:16px;z-index:2}
.login-field input{width:100%;padding:15px 16px;border-radius:14px;font-size:.95rem;background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--txt);transition:all .25s}
.login-field input:focus{border-color:var(--cyan);box-shadow:0 0 0 4px rgba(0,229,255,.14)}
.login-attempts{position:relative;z-index:2;font-size:.78rem;color:var(--red);margin-top:14px;min-height:1.2em}

.admin-dashboard{position:fixed;inset:0;z-index:2000;background:rgba(4,5,13,.97);backdrop-filter:blur(20px);opacity:0;pointer-events:none;transition:opacity .35s;display:flex;flex-direction:column;overflow:hidden}
.admin-dashboard.open{opacity:1;pointer-events:auto}
.admin-dash-inner{width:100%;height:100%;padding:24px;display:flex;flex-direction:column;gap:20px;overflow:hidden;max-width:1400px;margin:0 auto}
.admin-dash-header{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;padding-bottom:16px;border-bottom:1px solid var(--border)}
.admin-dash-title{display:flex;align-items:center;gap:14px}
.admin-icon{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:1.4rem;color:#fff;background:var(--grad)}
.admin-dash-title h2{font-size:1.4rem;margin:0}
.admin-live{font-size:.78rem;color:var(--muted);display:flex;align-items:center;gap:6px}
.admin-live i{display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--green);box-shadow:0 0 10px var(--green);animation:blink 2s infinite}
.admin-dash-actions{display:flex;gap:10px;align-items:center}
.admin-dash-close{width:42px;height:42px;border-radius:12px;cursor:pointer;display:grid;place-items:center;color:var(--muted);background:rgba(255,255,255,.05);border:1px solid var(--border);transition:.25s}
.admin-dash-close:hover{background:rgba(255,77,109,.15);border-color:var(--red);color:var(--red);transform:rotate(90deg)}
.admin-stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.admin-stat{display:flex;align-items:center;gap:14px;padding:18px 20px;background:var(--surface);border:1px solid var(--border);border-radius:18px}
.admin-stat:hover{transform:translateY(-3px);border-color:rgba(0,229,255,.3)}
.admin-stat-icon{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:1.2rem;flex-shrink:0}
.si-1{background:rgba(0,229,255,.12);color:var(--cyan);border:1px solid rgba(0,229,255,.3)}
.si-2{background:rgba(255,46,147,.12);color:var(--pink);border:1px solid rgba(255,46,147,.3)}
.si-3{background:rgba(34,230,166,.12);color:var(--green);border:1px solid rgba(34,230,166,.3)}
.si-4{background:rgba(255,201,60,.12);color:var(--gold);border:1px solid rgba(255,201,60,.3)}
.admin-stat b{display:block;font-family:var(--display);font-size:1.5rem;font-weight:700;line-height:1.2}
.admin-stat span{font-size:.8rem;color:var(--muted)}
.admin-toolbar{display:flex;gap:12px;flex-wrap:wrap}
.admin-search{flex:1;min-width:240px;display:flex;align-items:center;gap:10px;padding:12px 18px;border-radius:40px;background:var(--surface);border:1px solid var(--border)}
.admin-search:focus-within{border-color:var(--cyan)}
.admin-search input{flex:1;background:none;border:none;font-size:.92rem;color:var(--txt)}
.admin-filter{padding:12px 18px;border-radius:40px;font-size:.9rem;cursor:pointer;background:var(--surface);border:1px solid var(--border);color:var(--txt)}
.admin-filter option{background:#0a0c18;color:var(--txt)}
.admin-table-wrap{flex:1;overflow:auto;border-radius:18px;background:var(--surface);border:1px solid var(--border);position:relative}
.admin-table{width:100%;border-collapse:collapse;font-size:.88rem}
.admin-table thead{position:sticky;top:0;z-index:2;background:rgba(10,12,24,.98)}
.admin-table thead th{padding:14px 16px;text-align:left;font-weight:600;font-size:.78rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);border-bottom:1px solid var(--border);white-space:nowrap}
.admin-table tbody tr{border-bottom:1px solid rgba(255,255,255,.04);transition:background .25s}
.admin-table tbody tr:hover{background:rgba(0,229,255,.04)}
.admin-table tbody td{padding:14px 16px;color:var(--txt);vertical-align:top}
.admin-table td.col-msg{max-width:220px;color:var(--muted);font-size:.85rem}
.admin-table td.col-date{color:var(--muted);font-size:.82rem;white-space:nowrap}
.admin-table td.col-idx{color:var(--muted);font-weight:600}
.admin-table td.col-contact a{color:var(--cyan);display:block;font-size:.85rem}
.status-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:30px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.status-new{background:rgba(255,46,147,.15);color:var(--pink);border:1px solid rgba(255,46,147,.35)}
.status-contacted{background:rgba(34,230,166,.15);color:var(--green);border:1px solid rgba(34,230,166,.35)}
.status-closed{background:rgba(139,147,171,.15);color:var(--muted);border:1px solid rgba(139,147,171,.35)}
.row-actions{display:flex;gap:6px;flex-wrap:wrap}
.row-action{width:32px;height:32px;border-radius:8px;cursor:pointer;display:grid;place-items:center;font-size:.9rem;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--muted);transition:.25s}
.row-action:hover{transform:translateY(-2px)}
.row-action.act-contact:hover{background:rgba(34,230,166,.15);border-color:var(--green);color:var(--green)}
.row-action.act-close:hover{background:rgba(139,147,171,.15);border-color:var(--muted);color:var(--txt)}
.row-action.act-del:hover{background:rgba(255,77,109,.15);border-color:var(--red);color:var(--red)}
.admin-empty{position:absolute;inset:0;display:none;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:var(--muted);padding:40px}
.admin-empty.show{display:flex}
.admin-empty h4{color:var(--txt);font-size:1.15rem;margin-bottom:6px}

.toast-wrap{position:fixed;top:90px;right:24px;z-index:3000;display:flex;flex-direction:column;gap:10px;pointer-events:none}
.toast{display:flex;align-items:center;gap:12px;padding:14px 18px;border-radius:14px;min-width:260px;max-width:380px;background:rgba(10,12,24,.98);border:1px solid var(--border);box-shadow:0 20px 50px -12px rgba(0,0,0,.9);pointer-events:auto;animation:toastIn .4s cubic-bezier(.2,.8,.2,1) backwards;font-size:.9rem;color:var(--txt)}
.toast.removing{animation:toastOut .3s forwards}
@keyframes toastIn{from{opacity:0;transform:translateX(60px)}}
@keyframes toastOut{to{opacity:0;transform:translateX(60px)}}
.toast .t-icon{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;font-size:1rem;flex-shrink:0}
.toast.success{border-color:rgba(34,230,166,.5)}
.toast.success .t-icon{background:rgba(34,230,166,.15);color:var(--green)}
.toast.error{border-color:rgba(255,77,109,.5)}
.toast.error .t-icon{background:rgba(255,77,109,.15);color:var(--red)}
.toast.info .t-icon{background:rgba(0,229,255,.15);color:var(--cyan)}

.back-top{position:fixed;bottom:96px;right:24px;width:48px;height:48px;border-radius:14px;background:var(--surface2);border:1px solid var(--border);color:var(--cyan);display:grid;place-items:center;cursor:pointer;opacity:0;pointer-events:none;transition:all .3s;z-index:999}
.back-top.show{opacity:1;pointer-events:auto}
.back-top:hover{transform:translateY(-4px);border-color:var(--cyan)}
.wa-float{position:fixed;bottom:24px;left:24px;width:54px;height:54px;border-radius:50%;background:#25d366;color:#fff;display:grid;place-items:center;font-size:1.6rem;z-index:999;box-shadow:0 10px 30px -8px rgba(37,211,102,.7);transition:.3s;text-decoration:none}
.wa-float:hover{transform:scale(1.1)}

@media(max-width:1024px){
  .hero-grid{grid-template-columns:1fr;gap:50px;text-align:center}
  .hero-copy .lead{margin-left:auto;margin-right:auto}
  .hero-btns,.hero-trust{justify-content:center}
  .hero-visual{height:360px;order:-1}
  .contact-grid{grid-template-columns:1fr;gap:40px}
  .footer-grid{grid-template-columns:1fr 1fr}
  .admin-stats-row{grid-template-columns:repeat(2,1fr)}
  .nav-cta{display:none}
  .kit-showcase{grid-template-columns:1fr;gap:40px;text-align:center}
  .kit-showcase-reverse{direction:ltr}
  .kit-highlights-grid{justify-content:center}
  .kit-detail-actions{justify-content:center}
  .stem-packages{grid-template-columns:1fr;gap:24px}
  .founders-grid{grid-template-columns:1fr;gap:24px}
}
@media(max-width:820px){
  .menu{position:fixed;top:0;right:-100%;width:min(320px,85vw);height:100vh;flex-direction:column;align-items:stretch;gap:6px;padding:90px 24px 30px;background:rgba(6,7,15,.98);backdrop-filter:blur(24px);border-left:1px solid var(--border);transition:right .4s cubic-bezier(.2,.8,.2,1);z-index:999}
  .menu.open{right:0}
  .menu a{padding:14px 18px;font-size:1rem}
  .burger{display:flex}
  .stats-strip{grid-template-columns:repeat(2,1fr);padding:28px 20px;gap:24px 14px}
  .stat:nth-child(3)::before{display:none}
  section{padding:70px 0}
  .admin-dash-header{flex-direction:column;align-items:flex-start}
  .admin-dash-actions{width:100%;justify-content:space-between}
  .admin-table thead th:nth-child(5),.admin-table tbody td.col-msg{display:none}
}
@media(max-width:600px){
  .hero{padding:140px 0 60px}
  .hero-visual{height:300px}
  .hero-card{padding:22px 18px}
  .hero-trust{gap:24px}
  .hero-trust b{font-size:1.3rem}
  .form-row{grid-template-columns:1fr}
  .form-card{padding:24px}
  .footer-grid{grid-template-columns:1fr;gap:30px}
  .footer-bottom{flex-direction:column;text-align:center}
  .stats-strip{padding:24px 18px;gap:14px}
  .chat-fab{bottom:16px;right:16px;width:54px;height:54px;font-size:1.3rem}
  .chat-window{bottom:82px;right:16px;left:16px;width:auto}
  .admin-dash-inner{padding:14px}
  .admin-stats-row{grid-template-columns:1fr 1fr;gap:10px}
  .admin-stat{padding:12px 14px}
  .admin-stat b{font-size:1.2rem}
  .admin-table thead th:nth-child(2),.admin-table tbody td.col-name,.admin-table thead th:nth-child(4),.admin-table tbody td.col-prog{display:none}
  .admin-login-modal{padding:38px 24px 30px}
  .admin-dash-title h2{font-size:1.15rem}
  .toast-wrap{top:78px;right:12px;left:12px}
  .toast{min-width:auto;max-width:none}
  .kit-image-wrapper{padding:24px}
  .kit-float-badge{font-size:.68rem;padding:6px 10px}
  .kit-highlights-grid{grid-template-columns:1fr}
  .kit-detail-actions{flex-direction:column}
  .kit-detail-actions .btn{width:100%}
  .stem-package-card{padding:32px 24px 28px}
  .stem-package-card h3{font-size:1.35rem}
  .stem-package-badge{top:16px;right:16px;font-size:.65rem}
  .back-top{bottom:78px;right:16px;width:44px;height:44px}
  .wa-float{bottom:16px;left:16px;width:48px;height:48px;font-size:1.4rem}
  .founder-card{padding:30px 22px 24px}
  .founder-img-wrap{width:120px;height:120px}
  .founder-card h3{font-size:1.25rem}
}
@media(max-width:400px){
  .hero-btns .btn{width:100%}
  .btn{padding:13px 24px;font-size:.92rem}
  .admin-stats-row{grid-template-columns:1fr}
  .stat+.stat::before{display:none}
}
@media(prefers-reduced-motion:reduce){
  *,*::before,*::after{animation-duration:.01ms !important;transition-duration:.01ms !important}
  .reveal{opacity:1;transform:none}
}
</style>
</head>
<body>

<div class="page-loader" id="pageLoader"><div class="loader-ring"></div></div>
<div class="scroll-progress" id="scrollProgress"></div>
<div class="cursor-glow" id="cursorGlow"></div>

<div class="bg-fx">
  <div class="grid"></div>
  <div class="blob b1"></div><div class="blob b2"></div><div class="blob b3"></div>
</div>

<header class="nav" id="nav">
  <div class="container nav-inner">
    <a href="#home" class="logo"><span class="logo-mark">AE</span><span class="logo-txt">Aethel<em>botics</em></span></a>
    <nav class="menu" id="menu">
      <a href="#home" class="active">Home</a>
      <a href="#about">About</a>
      <a href="#founders">Founders</a>
      <a href="#programs">Programs</a>
      <a href="#kits">Kits</a>
      <a href="#stemlab">STEM Lab</a>
      <a href="#contact">Enquiry</a>
    </nav>
    <div class="nav-actions">
      <button class="admin-btn" id="adminBtn" aria-label="Admin">🔒<span class="admin-badge hidden" id="adminBadge">0</span></button>
      <a href="#contact" class="btn btn-grad btn-sm nav-cta">Book Free Demo</a>
      <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<div class="menu-backdrop" id="menuBackdrop"></div>

<section class="hero" id="home">
  <canvas id="heroCanvas"></canvas>
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow reveal">Robotics • STEAM • Innovation</span>
      <h1 class="reveal d1">Build the Future with <span class="grad-txt shimmer">Robotics &amp; STEAM</span> Learning</h1>
      <p class="lead reveal d2">Hands-on training for <b>Class 1–12</b>, <b>BTech</b>, <b>BCA</b> &amp; <b>MCA</b> — Kits, Final Year Projects &amp; <b>STEM Lab at ₹2 Lakhs</b>.</p>
      <div class="typed-line reveal d3" id="typed">Robotics for Class 1–12<span class="cur"></span></div>
      <div class="hero-btns reveal d4">
        <a href="#contact" class="btn btn-grad">🚀 Start Your Journey</a>
        <a href="#kits" class="btn btn-ghost">📦 Explore Kits</a>
      </div>
      <div class="hero-trust reveal d5">
        <div><b data-count="8500">8,500</b><span>Students Trained</span></div>
        <div><b data-count="420">420</b><span>Projects Delivered</span></div>
        <div><b data-count="98">98</b><span>% Satisfaction</span></div>
      </div>
    </div>
    <div class="hero-visual reveal d2">
      <div class="ring r1"></div><div class="ring r2"></div><div class="ring r3"></div>
      <div class="hero-card tilt-card"><div class="chip">🧠</div><h4>STEAM Mastery Track</h4><p>Science • Tech • Engineering • Arts • Math</p></div>
    </div>
  </div>
</section>

<section id="about">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Why Aethelbotics</span>
      <h2 class="section-title reveal d1">Learning That Actually <span class="grad-txt shimmer">Builds Things</span></h2>
      <p class="section-sub reveal d2">Real hardware, real code, real projects — guided by expert mentors.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal tilt-card"><div class="icon-wrap">⚙️</div><h3>Hands-On STEAM Labs</h3><p>Assemble circuits, sensors, motors &amp; microcontrollers live.</p></div>
      <div class="card reveal d1 tilt-card"><div class="icon-wrap">🤖</div><h3>1-on-1 Mentor Support</h3><p>Dedicated doubt sessions &amp; progress tracking.</p></div>
      <div class="card reveal d2 tilt-card"><div class="icon-wrap">📄</div><h3>Final Year Projects</h3><p>Code, circuit, documentation, PPT &amp; live viva prep.</p></div>
      <div class="card reveal tilt-card"><div class="icon-wrap">📚</div><h3>STEAM Books</h3><p>Illustrated workbooks for Indian curriculum.</p></div>
      <div class="card reveal d1 tilt-card"><div class="icon-wrap">🏆</div><h3>Competition Prep</h3><p>Olympiads, science fairs &amp; hackathons.</p></div>
      <div class="card reveal d2 tilt-card"><div class="icon-wrap">💼</div><h3>Placement Support</h3><p>Resume, interviews &amp; internships for BTech/BCA/MCA.</p></div>
    </div>
  </div>
</section>

<!-- ============ FOUNDERS SECTION ============ -->
<section id="founders">
  <div class="container">
    <div class="center" style="margin-bottom:20px">
      <span class="eyebrow reveal">Leadership</span>
      <h2 class="section-title reveal d1">Meet Our <span class="grad-txt shimmer">Founders</span></h2>
      <p class="section-sub reveal d2">The visionaries behind Aethelbotics — passionate about building India's next generation of innovators.</p>
    </div>

    <div class="founders-grid">
      <!-- Founder: Atul Srivastav -->
      <div class="founder-card reveal tilt-card">
        <div class="founder-glow"></div>
        <div class="founder-img-wrap">
          <img src="assets/founder-atul.jpg" alt="Atul Srivastav — Founder" class="founder-img" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
          <div class="founder-img-fallback" style="display:none">👨‍💼</div>
          <div class="founder-badge">🚀</div>
        </div>
        <span class="founder-role">Founder &amp; CEO</span>
        <h3>Atul Srivastav</h3>
        <p class="founder-bio">Visionary engineer and educator with a passion for making robotics &amp; STEAM education accessible to every Indian student. Atul leads the mission to bring hands-on innovation into classrooms across the country.</p>
        <div class="founder-socials">
          <a href="https://www.linkedin.com/in/atul-srivastav" target="_blank" rel="noopener" class="li" aria-label="LinkedIn">💼</a>
          <a href="https://www.instagram.com/aethelbotics" target="_blank" rel="noopener" class="ig" aria-label="Instagram">📷</a>
          <a href="https://www.facebook.com/aethelbotics" target="_blank" rel="noopener" class="fb" aria-label="Facebook">👍</a>
          <a href="https://www.youtube.com/@aethelbotics" target="_blank" rel="noopener" class="yt" aria-label="YouTube">▶️</a>
        </div>
      </div>

      <!-- Co-Founder: Shubham Srivastav -->
      <div class="founder-card cofounder reveal d1 tilt-card">
        <div class="founder-glow"></div>
        <div class="founder-img-wrap">
          <img src="assets/cofounder-shubham.jpg" alt="Shubham Srivastav — Co-Founder" class="founder-img" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
          <div class="founder-img-fallback" style="display:none">👨‍💻</div>
          <div class="founder-badge">⚡</div>
        </div>
        <span class="founder-role">Co-Founder &amp; CTO</span>
        <h3>Shubham Srivastav</h3>
        <p class="founder-bio">Tech innovator and mentor who drives product development, curriculum design, and technical excellence at Aethelbotics. Shubham ensures every student gets industry-grade learning with real-world projects.</p>
        <div class="founder-socials">
          <a href="https://www.linkedin.com/in/shubham-srivastav" target="_blank" rel="noopener" class="li" aria-label="LinkedIn">💼</a>
          <a href="https://www.instagram.com/aethelbotics" target="_blank" rel="noopener" class="ig" aria-label="Instagram">📷</a>
          <a href="https://www.facebook.com/aethelbotics" target="_blank" rel="noopener" class="fb" aria-label="Facebook">👍</a>
          <a href="https://www.youtube.com/@aethelbotics" target="_blank" rel="noopener" class="yt" aria-label="YouTube">▶️</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="container">
    <div class="stats-strip reveal">
      <div class="stat"><b data-count="8500">8,500</b><span>Students Trained</span></div>
      <div class="stat"><b data-count="420">420</b><span>Projects Delivered</span></div>
      <div class="stat"><b data-count="120">120</b><span>Partner Schools</span></div>
      <div class="stat"><b data-count="35">35</b><span>Expert Mentors</span></div>
    </div>
  </div>
</section>

<section id="programs">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Our Programs</span>
      <h2 class="section-title reveal d1">Courses for <span class="grad-txt shimmer">Every Level</span></h2>
    </div>
    <div class="grid-3">
      <div class="card program-card reveal tilt-card"><span class="tag">Class 1–5</span><h3>Junior Robotics &amp; STEAM</h3><p>Playful intro to science, block coding &amp; creative building.</p></div>
      <div class="card program-card reveal d1 tilt-card"><span class="tag">Class 6–8</span><h3>Robotics Foundation</h3><p>Arduino basics, sensors &amp; mini robot car.</p></div>
      <div class="card program-card reveal d2 tilt-card"><span class="tag">Class 9–12</span><h3>Advanced Robotics &amp; IoT</h3><p>Python, ESP32 IoT &amp; AI basics.</p></div>
      <div class="card program-card reveal tilt-card"><span class="tag">B.Tech</span><h3>BTech Final Year</h3><p>Embedded, IoT, AI/ML &amp; Robotics projects.</p></div>
      <div class="card program-card reveal d1 tilt-card"><span class="tag">BCA</span><h3>BCA Project Program</h3><p>Web, mobile &amp; database projects.</p></div>
      <div class="card program-card reveal d2 tilt-card"><span class="tag">MCA</span><h3>MCA Advanced Projects</h3><p>AI/ML, full-stack &amp; research guidance.</p></div>
    </div>
  </div>
</section>

<section id="kits">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Learning Kits</span>
      <h2 class="section-title reveal d1">Kits With <span class="grad-txt shimmer">Everything You Need</span></h2>
    </div>
    <div class="kits-wrapper">
      <div class="kit-showcase reveal">
        <div class="kit-image-side">
          <div class="kit-image-wrapper">
            <div class="kit-image-glow"></div>
            <div style="font-size:6rem">📡</div>
            <div class="kit-float-badge badge-cyan">📡 IoT Ready</div>
          </div>
        </div>
        <div class="kit-content-side">
          <span class="kit-badge-tag">Best Seller</span>
          <h3>ESP32 IoT Starter Kit</h3>
          <p>17 components, 12+ projects — Wi-Fi + Bluetooth IoT learning.</p>
          <div class="kit-highlights-grid">
            <div class="kit-highlight-item">📦 17 Components</div>
            <div class="kit-highlight-item">📖 12+ Projects</div>
            <div class="kit-highlight-item">📶 Wi-Fi + BT</div>
            <div class="kit-highlight-item">🎯 Beginner Friendly</div>
          </div>
          <div class="kit-detail-actions">
            <a href="#contact" class="btn btn-grad">Order ESP32 Kit</a>
            <a href="#contact" class="btn btn-ghost">Request Demo</a>
          </div>
        </div>
      </div>
      <div class="kit-showcase kit-showcase-reverse reveal d1">
        <div class="kit-image-side">
          <div class="kit-image-wrapper kit-image-wrapper-alt">
            <div class="kit-image-glow glow-violet"></div>
            <div style="font-size:6rem">🤖</div>
            <div class="kit-float-badge badge-violet">💻 Beginner</div>
          </div>
        </div>
        <div class="kit-content-side">
          <span class="kit-badge-tag kit-tag-alt">Popular</span>
          <h3>Arduino IoT Kit</h3>
          <p>13 components, 12+ projects — Arduino Uno R3 fundamentals.</p>
          <div class="kit-highlights-grid">
            <div class="kit-highlight-item">📦 13 Components</div>
            <div class="kit-highlight-item">📖 12+ Projects</div>
            <div class="kit-highlight-item">🎯 Beginner Friendly</div>
            <div class="kit-highlight-item">🇮🇳 Made in India</div>
          </div>
          <div class="kit-detail-actions">
            <a href="#contact" class="btn btn-grad">Order Arduino Kit</a>
            <a href="#contact" class="btn btn-ghost">Request Demo</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="stemlab">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">For Schools</span>
      <h2 class="section-title reveal d1">We Provide <span class="grad-txt shimmer">STEM Labs</span></h2>
    </div>
    <div class="stem-packages">
      <div class="stem-package-card reveal tilt-card">
        <span class="stem-package-badge">Basic</span>
        <div class="stem-package-icon sp-basic">🧪</div>
        <h3>STEM Lab — Basic</h3>
        <p class="stem-package-desc">Starter lab for schools — Class 6–10 with essential kits.</p>
        <div class="stem-package-price"><span class="price-currency">₹</span><span class="price-amount">1,50,000</span></div>
        <p class="price-note">+ GST · One-time</p>
        <ul class="stem-package-features">
          <li><span class="check">✓</span> 20 Kits</li>
          <li><span class="check">✓</span> 1 Year Curriculum</li>
          <li><span class="check">✓</span> Teacher Training</li>
          <li><span class="check">✓</span> Workbooks</li>
        </ul>
        <a href="#contact" class="btn btn-ghost btn-block">Get Quote</a>
      </div>
      <div class="stem-package-card stem-package-premium reveal d1 tilt-card">
        <span class="stem-package-badge premium-badge">Premium ⭐</span>
        <div class="stem-package-icon sp-premium">🚀</div>
        <h3>STEM Lab — Premium</h3>
        <p class="stem-package-desc">Full AI + IoT + Robotics + 3D printer lab with 2-year curriculum.</p>
        <div class="stem-package-price"><span class="price-currency">₹</span><span class="price-amount">2,00,000</span></div>
        <p class="price-note">+ GST · One-time</p>
        <ul class="stem-package-features">
          <li><span class="check">✓</span> 40+ Kits</li>
          <li><span class="check">✓</span> 2 Year Curriculum</li>
          <li><span class="check">✓</span> 3D Printer</li>
          <li><span class="check">✓</span> Competition Prep</li>
          <li><span class="check">✓</span> Dedicated Mentor</li>
        </ul>
        <a href="#contact" class="btn btn-grad btn-block">Book Free Demo</a>
      </div>
    </div>
  </div>
</section>

<section id="faq">
  <div class="container">
    <div class="center" style="margin-bottom:40px">
      <span class="eyebrow reveal">FAQ</span>
      <h2 class="section-title reveal d1">Common <span class="grad-txt shimmer">Questions</span></h2>
    </div>
    <div style="max-width:760px;margin:0 auto">
      <div class="faq-item reveal"><button class="faq-q">Free demo le sakte hain? <span class="plus">+</span></button><div class="faq-a"><p>Haan! Contact form bharo — hum 24 hours me call karte hain.</p></div></div>
      <div class="faq-item reveal d1"><button class="faq-q">Kits shipping free hai? <span class="plus">+</span></button><div class="faq-a"><p>Haan, poore India me free shipping.</p></div></div>
      <div class="faq-item reveal d2"><button class="faq-q">Final year project me kya milta hai? <span class="plus">+</span></button><div class="faq-a"><p>Code, circuit, explanation, report, PPT &amp; viva prep.</p></div></div>
      <div class="faq-item reveal d3"><button class="faq-q">STEM Lab setup time? <span class="plus">+</span></button><div class="faq-a"><p>15–20 working days.</p></div></div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="container">
    <div class="center" style="margin-bottom:50px">
      <span class="eyebrow reveal">Enquiry</span>
      <h2 class="section-title reveal d1">Get in <span class="grad-txt shimmer">Touch</span></h2>
    </div>
    <div class="contact-grid">
      <div class="contact-info reveal">
        <div class="contact-item"><div class="icon-wrap">📞</div><div><b>Phone / WhatsApp</b><span><a href="tel:+919999999999">+91 9616881048</a></span></div></div>
        <div class="contact-item"><div class="icon-wrap">📧</div><div><b>Email</b><span><a href="mailto:hello@aethelbotics.com">WWW.aethelbotics.com</a></span></div></div>
        <div class="contact-item"><div class="icon-wrap">📍</div><div><b>Address</b><span>UP, India</span></div></div>
        <div class="contact-item"><div class="icon-wrap">🌐</div><div><b>Follow Us</b><span style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px">
          <a href="https://www.facebook.com/share/1ACJkGqK2c/" target="_blank" rel="noopener" class="fb" style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:40px;background:rgba(24,119,242,.12);border:1px solid rgba(24,119,242,.35);color:#4d9aff;font-size:.82rem;font-weight:600">👍 Facebook</a>
          <a href="https://www.instagram.com/aethelbotics5331/" target="_blank" rel="noopener" class="ig" style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:40px;background:rgba(220,39,67,.12);border:1px solid rgba(220,39,67,.35);color:#ff5a7a;font-size:.82rem;font-weight:600">📷 Instagram</a>
          <a href="www.youtube.com/@Airoboticsbyatulsir" target="_blank" rel="noopener" class="yt" style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:40px;background:rgba(255,0,0,.12);border:1px solid rgba(255,0,0,.35);color:#ff4d4d;font-size:.82rem;font-weight:600">▶️ YouTube</a>
        </span></div></div>
      </div>
      <form class="form-card reveal d1" id="enquiryForm" novalidate>
        <div class="form-row">
          <div class="form-group"><label>Full Name *</label><input id="fName" type="text" required placeholder="Your name"></div>
          <div class="form-group"><label>Phone *</label><input id="fPhone" type="tel" required placeholder="+91 99999 99999"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Email *</label><input id="fEmail" type="email" required placeholder="you@email.com"></div>
          <div class="form-group"><label>Program *</label>
            <select id="fProg" required>
              <option value="">Select program</option>
              <option>Junior Robotics (Class 1–5)</option>
              <option>Robotics Foundation (Class 6–8)</option>
              <option>Advanced Robotics &amp; IoT (Class 9–12)</option>
              <option>BTech Final Year Project</option>
              <option>BCA Project</option>
              <option>MCA Project</option>
              <option>ESP32 IoT Kit</option>
              <option>Arduino IoT Kit</option>
              <option>STEM Lab — Basic</option>
              <option>STEM Lab — Premium</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div class="form-group full" style="margin-bottom:16px"><label>Message</label><textarea id="fMsg" placeholder="Tell us your requirement..."></textarea></div>
        <button type="submit" class="btn btn-grad btn-block" id="submitBtn"><span class="btn-label">Send Enquiry</span><span class="btn-loader"></span></button>
      </form>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#home" class="logo"><span class="logo-mark">AE</span><span class="logo-txt">Aethel<em>botics</em></span></a>
        <p>Robotics &amp; STEM learning across India — building the next generation of innovators.</p>
        <div class="social-links" style="margin-top:18px">
          <a href="https://www.facebook.com/share/1ACJkGqK2c/" target="_blank" rel="noopener" class="fb" aria-label="Facebook">👍</a>
          <a href="https://www.instagram.com/aethelbotics5331/" target="_blank" rel="noopener" class="ig" aria-label="Instagram">📷</a>
          <a href="www.youtube.com/@Airoboticsbyatulsir" target="_blank" rel="noopener" class="yt" aria-label="YouTube">▶️</a>
          <a href="https://www.linkedin.com/company/aethelbotics" target="_blank" rel="noopener" class="li" aria-label="LinkedIn">💼</a>
          <a href="https://wa.me/9616881048" target="_blank" rel="noopener" class="wa" aria-label="WhatsApp">💬</a>
        </div>
      </div>
      <div class="footer-col"><h5>Programs</h5><ul><li><a href="#programs">Class 1–5</a></li><li><a href="#programs">Class 6–8</a></li><li><a href="#programs">Class 9–12</a></li><li><a href="#programs">BTech / BCA / MCA</a></li></ul></div>
      <div class="footer-col"><h5>Company</h5><ul><li><a href="#about">About</a></li><li><a href="#founders">Founders</a></li><li><a href="#kits">Kits</a></li><li><a href="#stemlab">STEM Lab</a></li><li><a href="#contact">Contact</a></li></ul></div>
      <div class="footer-col"><h5>Follow Us</h5><ul>
        <li><a href="https://www.facebook.com/share/1ACJkGqK2c/" target="_blank" rel="noopener">👍 Facebook</a></li>
        <li><a href="https://www.instagram.com/aethelbotics5331/" target="_blank" rel="noopener">📷 Instagram</a></li>
        <li><a href="https://www.youtube.com/@aethelbotics" target="_blank" rel="noopener">▶️ YouTube</a></li>
        <li><a href="https://www.linkedin.com/company/aethelbotics" target="_blank" rel="noopener">💼 LinkedIn</a></li>
        <li><a href="https://wa.me/9616881048" target="_blank" rel="noopener">💬 WhatsApp</a></li>
      </ul></div>
    </div>
    <div class="footer-bottom">
      <span>© <span id="year"></span> Aethelbotics. All rights reserved.</span>
      <span>Made with ❤️ in India</span>
    </div>
  </div>
</footer>

<a href="https://wa.me/9616881048" class="wa-float" target="_blank" aria-label="WhatsApp">💬</a>
<button class="back-top" id="backTop" aria-label="Top">🚀</button>

<button class="chat-fab" id="chatFab" aria-label="Chat">💬<span class="notif">1</span></button>
<div class="chat-window" id="chatWindow">
  <div class="chat-head"><div class="bot-avatar">🤖</div><div class="bot-info"><b>Aethel Assistant</b><span>Online now</span></div><button class="chat-close" id="chatClose">✕</button></div>
  <div class="chat-body" id="chatBody"></div>
  <div class="chat-quick" id="chatQuick">
    <button data-q="Kits price?">Kits price</button>
    <button data-q="Free demo?">Free demo</button>
    <button data-q="STEM Lab price?">STEM Lab</button>
    <button data-q="Final year project?">Final year project</button>
  </div>
  <div class="chat-foot"><input id="chatInput" placeholder="Type..."><button id="chatSend">➤</button></div>
</div>

<div class="modal-backdrop" id="loginModal">
  <div class="admin-login-modal">
    <button class="modal-close" id="loginClose">✕</button>
    <div class="login-icon">🔒</div>
    <h3>Admin Login</h3>
    <p>Enter credentials</p>
    <form id="loginForm" novalidate>
      <div class="login-field"><input id="loginUser" placeholder="Username" autocomplete="username" required></div>
      <div class="login-field"><input id="loginPass" type="password" placeholder="Password" autocomplete="current-password" required></div>
      <button type="submit" class="btn btn-grad btn-block" id="loginBtn"><span class="btn-label">Login</span><span class="btn-loader"></span></button>
      <div class="login-attempts" id="loginAttempts"></div>
    </form>
  </div>
</div>

<div class="admin-dashboard" id="adminDashboard">
  <div class="admin-dash-inner">
    <div class="admin-dash-header">
      <div class="admin-dash-title"><div class="admin-icon">📊</div><div><h2>Admin Dashboard</h2><div class="admin-live"><i></i> Live enquiries</div></div></div>
      <div class="admin-dash-actions">
        <button class="btn btn-ghost btn-sm" id="exportBtn">⬇ Export CSV</button>
        <button class="btn btn-ghost btn-sm" id="logoutBtn">🚪 Logout</button>
        <button class="admin-dash-close" id="dashClose">✕</button>
      </div>
    </div>
    <div class="admin-stats-row">
      <div class="admin-stat"><div class="admin-stat-icon si-1">📧</div><div><b id="statTotal">0</b><span>Total</span></div></div>
      <div class="admin-stat"><div class="admin-stat-icon si-2">✨</div><div><b id="statNew">0</b><span>New</span></div></div>
      <div class="admin-stat"><div class="admin-stat-icon si-3">✓</div><div><b id="statContacted">0</b><span>Contacted</span></div></div>
      <div class="admin-stat"><div class="admin-stat-icon si-4">🏆</div><div><b id="statClosed">0</b><span>Closed</span></div></div>
    </div>
    <div class="admin-toolbar">
      <div class="admin-search"><input id="searchInput" placeholder="Search..."></div>
      <select class="admin-filter" id="filterStatus"><option value="all">All</option><option value="new">New</option><option value="contacted">Contacted</option><option value="closed">Closed</option></select>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>#</th><th>Name</th><th>Contact</th><th>Program</th><th>Message</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody id="enquiryTableBody"></tbody>
      </table>
      <div class="admin-empty" id="adminEmpty"><div style="font-size:3rem;opacity:.4">📭</div><h4>No enquiries yet</h4></div>
    </div>
  </div>
</div>

<div class="toast-wrap" id="toastWrap"></div>

<script>
'use strict';
const API = 'index.php?action=';

window.addEventListener('load', () => setTimeout(() => document.getElementById('pageLoader')?.classList.add('hide'), 400));
document.getElementById('year').textContent = new Date().getFullYear();

const progress = document.getElementById('scrollProgress');
const nav = document.getElementById('nav');
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
  const sc = window.scrollY;
  const h = document.documentElement.scrollHeight - window.innerHeight;
  if(progress) progress.style.width = (sc/h*100) + '%';
  nav?.classList.toggle('scrolled', sc > 40);
  backTop?.classList.toggle('show', sc > 500);
});

const glow = document.getElementById('cursorGlow');
if(glow){
  window.addEventListener('mousemove', e => {
    glow.style.opacity = '1';
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
  });
}

const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
const backdrop = document.getElementById('menuBackdrop');
const closeMenu = () => { burger?.classList.remove('open'); menu?.classList.remove('open'); backdrop?.classList.remove('show'); };
burger?.addEventListener('click', () => { burger.classList.toggle('open'); menu.classList.toggle('open'); backdrop.classList.toggle('show'); });
backdrop?.addEventListener('click', closeMenu);
menu?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.menu a');
const ioNav = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){
      const id = e.target.id;
      navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#'+id));
    }
  });
}, {rootMargin:'-40% 0px -55% 0px'});
sections.forEach(s => ioNav.observe(s));

const ioReveal = new IntersectionObserver(entries => {
  entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('in'); ioReveal.unobserve(e.target); } });
}, {threshold:0.1});
document.querySelectorAll('.reveal').forEach(el => ioReveal.observe(el));

document.querySelectorAll('.tilt-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const px = (e.clientX-r.left)/r.width - .5;
    const py = (e.clientY-r.top)/r.height - .5;
    card.style.transform = `perspective(900px) rotateY(${px*8}deg) rotateX(${-py*8}deg) translateY(-6px)`;
  });
  card.addEventListener('mouseleave', () => card.style.transform = '');
});

const ioCount = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    const el = e.target;
    const target = +el.dataset.count;
    const start = performance.now();
    const dur = 1800;
    function tick(now){
      const p = Math.min((now-start)/dur, 1);
      const eased = 1 - Math.pow(1-p, 3);
      el.textContent = Math.floor(target*eased).toLocaleString('en-IN');
      if(p<1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString('en-IN');
    }
    requestAnimationFrame(tick);
    ioCount.unobserve(el);
  });
}, {threshold:0.5});
document.querySelectorAll('[data-count]').forEach(el => ioCount.observe(el));

const typedEl = document.getElementById('typed');
if(typedEl){
  const phrases = ['Robotics for Class 1–12','BTech Final Year Projects','STEM Lab Setup in Schools','IoT Kits & Mentorship','AI & Computer Vision Basics'];
  let pi=0, ci=0, deleting=false;
  const cur = typedEl.querySelector('.cur');
  function type(){
    const text = phrases[pi];
    if(!deleting){
      ci++; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === text.length){ deleting = true; return setTimeout(type, 1600); }
      setTimeout(type, 70);
    } else {
      ci--; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === 0){ deleting = false; pi = (pi+1)%phrases.length; return setTimeout(type, 300); }
      setTimeout(type, 35);
    }
  }
  type();
}

document.querySelectorAll('.faq-q').forEach(b => b.addEventListener('click', () => b.parentElement.classList.toggle('open')));
backTop?.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

document.querySelectorAll('.btn').forEach(btn => {
  btn.addEventListener('click', e => {
    const r = btn.getBoundingClientRect();
    const rip = document.createElement('span');
    rip.className = 'ripple';
    const size = Math.max(r.width, r.height);
    rip.style.width = rip.style.height = size+'px';
    rip.style.left = (e.clientX-r.left-size/2)+'px';
    rip.style.top = (e.clientY-r.top-size/2)+'px';
    btn.appendChild(rip);
    setTimeout(() => rip.remove(), 600);
  });
});

(function(){
  const canvas = document.getElementById('heroCanvas');
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  let w, h, particles = [];
  function resize(){ w = canvas.width = canvas.offsetWidth; h = canvas.height = canvas.offsetHeight; }
  function init(){
    particles = [];
    const count = Math.min(70, Math.floor(w*h/20000));
    for(let i=0;i<count;i++) particles.push({x:Math.random()*w,y:Math.random()*h,vx:(Math.random()-.5)*.6,vy:(Math.random()-.5)*.6,r:Math.random()*2+1});
  }
  function draw(){
    ctx.clearRect(0,0,w,h);
    for(let i=0;i<particles.length;i++){
      const p = particles[i];
      p.x += p.vx; p.y += p.vy;
      if(p.x<0||p.x>w) p.vx*=-1;
      if(p.y<0||p.y>h) p.vy*=-1;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fillStyle='rgba(0,229,255,.7)'; ctx.fill();
      for(let j=i+1;j<particles.length;j++){
        const q = particles[j];
        const d = Math.hypot(p.x-q.x, p.y-q.y);
        if(d<120){ ctx.beginPath(); ctx.moveTo(p.x,p.y); ctx.lineTo(q.x,q.y); ctx.strokeStyle=`rgba(168,85,247,${.18*(1-d/120)})`; ctx.stroke(); }
      }
    }
    requestAnimationFrame(draw);
  }
  resize(); init(); draw();
  window.addEventListener('resize', () => { resize(); init(); });
})();

window.toast = function(msg, type='info'){
  const wrap = document.getElementById('toastWrap');
  const icons = {success:'✓', error:'✕', info:'i'};
  const div = document.createElement('div');
  div.className = 'toast ' + type;
  div.innerHTML = `<div class="t-icon">${icons[type]||'i'}</div><div>${msg}</div>`;
  wrap.appendChild(div);
  setTimeout(() => { div.classList.add('removing'); setTimeout(()=>div.remove(), 300); }, 4000);
};

const enquiryForm = document.getElementById('enquiryForm');
const submitBtn = document.getElementById('submitBtn');
enquiryForm?.addEventListener('submit', async e => {
  e.preventDefault();
  const data = {
    name: document.getElementById('fName').value.trim(),
    phone: document.getElementById('fPhone').value.trim(),
    email: document.getElementById('fEmail').value.trim(),
    program: document.getElementById('fProg').value,
    message: document.getElementById('fMsg').value.trim()
  };
  if(!data.name || !data.phone || !data.email || !data.program) return toast('Please fill all required fields', 'error');
  submitBtn.classList.add('loading');
  try{
    const res = await fetch(API + 'submit', {method:'POST', headers:{'Content-Type':'application/json'}, credentials:'include', body:JSON.stringify(data)});
    const out = await res.json();
    if(out.success){ toast('Enquiry submitted!', 'success'); enquiryForm.reset(); }
    else toast(out.message || 'Something went wrong', 'error');
  } catch(err){ toast('Network error', 'error'); }
  finally { submitBtn.classList.remove('loading'); }
});

(function(){
  const fab = document.getElementById('chatFab');
  const win = document.getElementById('chatWindow');
  const close = document.getElementById('chatClose');
  const body = document.getElementById('chatBody');
  const input = document.getElementById('chatInput');
  const sendBtn = document.getElementById('chatSend');
  const quick = document.getElementById('chatQuick');
  if(!fab) return;

  const replies = [
    {k:['price','kit','cost','rate','kitna'], a:'ESP32 aur Arduino kits available hain! Exact price ke liye contact form bharo. Free shipping poore India me. 🚚'},
    {k:['demo','free','trial'], a:'Free demo ke liye Contact section me form bharo — hum 24 hours me call karenge. 📞'},
    {k:['stem','lab','school'], a:'STEM Lab Basic ₹1.5 Lakh, Premium ₹2 Lakh (3D printer + 2-year curriculum).'},
    {k:['project','final','btech','bca','mca','year'], a:'Final year projects me code, circuit, live explanation, report, PPT & viva prep sab included. 🎓'},
    {k:['class','student'], a:'Class 1–5 (Junior), 6–8 (Foundation), 9–12 (Advanced IoT).'},
    {k:['founder','atul','shubham'], a:'Our founders: Atul Srivastav (Founder & CEO) and Shubham Srivastav (Co-Founder & CTO). 🚀'},
    {k:['contact','call','phone'], a:'Call: +91 99999 99999 | Email: hello@aethelbotics.com'},
    {k:['hello','hi','hey'], a:'Namaste! 🙏 Kits, courses ya STEM Lab — kya jaanna hai?'}
  ];
  function addMsg(text, who='bot'){
    const div = document.createElement('div');
    div.className = 'msg ' + who; div.textContent = text;
    body.appendChild(div); body.scrollTop = body.scrollHeight;
  }
  function showTyping(){
    const div = document.createElement('div');
    div.className = 'msg bot typing';
    div.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';
    body.appendChild(div); body.scrollTop = body.scrollHeight;
    return div;
  }
  function reply(text){
    const t = text.toLowerCase();
    let found = replies.find(r => r.k.some(k => t.includes(k))) || {a:'Contact form bharo ya +91 99999 99999 par call karein. 😊'};
    const typ = showTyping();
    setTimeout(() => { typ.remove(); addMsg(found.a, 'bot'); }, 800);
  }
  fab.addEventListener('click', () => {
    win.classList.toggle('open');
    fab.querySelector('.notif')?.remove();
    if(win.classList.contains('open') && body.children.length === 0){
      setTimeout(() => addMsg('Namaste! 🙏 Main Aethel Assistant hoon. Kya jaanna hai?', 'bot'), 300);
    }
  });
  close.addEventListener('click', () => win.classList.remove('open'));
  function send(text){
    const msg = (text ?? input.value).trim();
    if(!msg) return;
    addMsg(msg, 'user'); input.value = ''; reply(msg);
  }
  sendBtn.addEventListener('click', () => send());
  input.addEventListener('keydown', e => { if(e.key === 'Enter') send(); });
  quick.querySelectorAll('button').forEach(b => b.addEventListener('click', () => send(b.dataset.q)));
})();

(function(){
  const adminBtn = document.getElementById('adminBtn');
  const adminBadge = document.getElementById('adminBadge');
  const loginModal = document.getElementById('loginModal');
  const loginClose = document.getElementById('loginClose');
  const loginForm = document.getElementById('loginForm');
  const loginBtn = document.getElementById('loginBtn');
  const loginAttempts = document.getElementById('loginAttempts');
  const dashboard = document.getElementById('adminDashboard');
  const dashClose = document.getElementById('dashClose');
  const logoutBtn = document.getElementById('logoutBtn');
  const exportBtn = document.getElementById('exportBtn');
  const tbody = document.getElementById('enquiryTableBody');
  const empty = document.getElementById('adminEmpty');
  const search = document.getElementById('searchInput');
  const filter = document.getElementById('filterStatus');

  let enquiries = [];
  let isAuthed = false;
  let attempts = 0;

  async function checkAuth(){
    try{
      const r = await fetch(API + 'get-enquiries', {credentials:'include'});
      const out = await r.json();
      if(out.success){ isAuthed = true; enquiries = out.data; render(); }
    }catch(e){}
  }
  checkAuth();

  adminBtn?.addEventListener('click', () => {
    if(isAuthed){ dashboard.classList.add('open'); loadEnquiries(); }
    else loginModal.classList.add('open');
  });
  loginClose?.addEventListener('click', () => loginModal.classList.remove('open'));
  loginModal?.addEventListener('click', e => { if(e.target === loginModal) loginModal.classList.remove('open'); });

  loginForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const username = document.getElementById('loginUser').value.trim();
    const password = document.getElementById('loginPass').value;
    if(!username || !password) return;
    if(attempts >= 5){ loginAttempts.textContent = 'Too many attempts'; return; }
    loginBtn.classList.add('loading');
    try{
      const r = await fetch(API + 'login', {method:'POST', headers:{'Content-Type':'application/json'}, credentials:'include', body:JSON.stringify({username, password})});
      const out = await r.json();
      if(out.success){ isAuthed = true; loginModal.classList.remove('open'); dashboard.classList.add('open'); loadEnquiries(); }
      else { attempts++; loginAttempts.textContent = `Invalid credentials (${attempts}/5)`; }
    } catch(err){ loginAttempts.textContent = 'Server error'; }
    finally { loginBtn.classList.remove('loading'); }
  });

  dashClose?.addEventListener('click', () => dashboard.classList.remove('open'));
  logoutBtn?.addEventListener('click', async () => {
    await fetch(API + 'logout', {credentials:'include'});
    isAuthed = false; dashboard.classList.remove('open'); toast('Logged out', 'info');
  });

  async function loadEnquiries(){
    try{
      const r = await fetch(API + 'get-enquiries', {credentials:'include'});
      const out = await r.json();
      if(out.success){ enquiries = out.data; render(); }
    }catch(e){ toast('Load failed', 'error'); }
  }

  function render(){
    const q = (search?.value || '').toLowerCase();
    const st = filter?.value || 'all';
    const filtered = enquiries.filter(x => {
      const matchQ = !q || (x.name+' '+x.phone+' '+x.email+' '+x.program).toLowerCase().includes(q);
      const matchS = st === 'all' || x.status === st;
      return matchQ && matchS;
    });
    document.getElementById('statTotal').textContent = enquiries.length;
    document.getElementById('statNew').textContent = enquiries.filter(x=>x.status==='new').length;
    document.getElementById('statContacted').textContent = enquiries.filter(x=>x.status==='contacted').length;
    document.getElementById('statClosed').textContent = enquiries.filter(x=>x.status==='closed').length;
    const newCount = enquiries.filter(x=>x.status==='new').length;
    adminBadge.textContent = newCount;
    adminBadge.classList.toggle('hidden', newCount === 0);

    tbody.innerHTML = '';
    if(filtered.length === 0){ empty.classList.add('show'); return; }
    empty.classList.remove('show');

    filtered.forEach((x, i) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="col-idx">${i+1}</td>
        <td class="col-name"><b>${esc(x.name)}</b></td>
        <td class="col-contact"><a href="tel:${esc(x.phone)}">${esc(x.phone)}</a><a href="mailto:${esc(x.email)}">${esc(x.email)}</a></td>
        <td class="col-prog">${esc(x.program)}</td>
        <td class="col-msg">${esc(x.message||'—')}</td>
        <td><span class="status-pill status-${x.status}">${x.status}</span></td>
        <td class="col-date">${new Date(x.created_at).toLocaleDateString('en-IN')}</td>
        <td><div class="row-actions">
          <button class="row-action act-contact" data-id="${x.id}" data-act="contacted">✓</button>
          <button class="row-action act-close" data-id="${x.id}" data-act="closed">✓✓</button>
          <button class="row-action act-del" data-id="${x.id}" data-act="delete">✕</button>
        </div></td>`;
      tbody.appendChild(tr);
    });
    tbody.querySelectorAll('.row-action').forEach(b => b.addEventListener('click', handleAction));
  }

  async function handleAction(e){
    const id = e.currentTarget.dataset.id;
    const act = e.currentTarget.dataset.act;
    if(act === 'delete' && !confirm('Delete this enquiry?')) return;
    try{
      const url = API + (act === 'delete' ? 'delete' : 'update-status');
      const body = act === 'delete' ? {id} : {id, status:act};
      const r = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}, credentials:'include', body:JSON.stringify(body)});
      const out = await r.json();
      if(out.success){ loadEnquiries(); toast('Updated', 'success'); }
    }catch(e){ toast('Failed', 'error'); }
  }

  search?.addEventListener('input', render);
  filter?.addEventListener('change', render);

  exportBtn?.addEventListener('click', () => {
    const rows = [['Name','Phone','Email','Program','Message','Status','Date']];
    enquiries.forEach(x => rows.push([x.name,x.phone,x.email,x.program,x.message||'',x.status,new Date(x.created_at).toLocaleString('en-IN')]));
    const csv = rows.map(r => r.map(c => `"${String(c).replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv], {type:'text/csv'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'enquiries-' + Date.now() + '.csv';
    a.click();
  });

  function esc(s){ return String(s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
})();
</script>
</body>
</html>
