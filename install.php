<?php
declare(strict_types=1);
$configPath=__DIR__.'/config.local.php';
if(is_file($configPath)){http_response_code(403);exit('سامانه قبلاً نصب شده است.');}
$error='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $host=trim($_POST['host']??'127.0.0.1');$port=(int)($_POST['port']??3306);$dbName=trim($_POST['db_name']??'irdownload');$dbUser=trim($_POST['db_user']??'root');$dbPass=(string)($_POST['db_pass']??'');$base=trim($_POST['base_path']??'/IRD');
 if(!preg_match('/^[a-zA-Z0-9_]+$/',$dbName))$error='نام دیتابیس نامعتبر است.';
 elseif(!preg_match('~^/[a-zA-Z0-9/_-]*$~',$base))$error='مسیر نصب نامعتبر است.';
 else try{
  $pdo=new PDO("mysql:host={$host};port={$port};charset=utf8mb4",$dbUser,$dbPass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  $pdo->exec("CREATE DATABASE IF NOT EXISTS \`{$dbName}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");$pdo->exec("USE \`{$dbName}\`");
  $schema=file_get_contents(__DIR__.'/database/schema.sql');foreach(array_filter(array_map('trim',explode(';',$schema))) as $sql)$pdo->exec($sql);
  $ensure=function(string $table,string $column,string $definition)use($pdo):void{$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?');$q->execute([$table,$column]);if((int)$q->fetchColumn()===0)$pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");};
  $ensure('admins','display_name',"VARCHAR(120) NOT NULL DEFAULT ''");$ensure('admins','role',"VARCHAR(30) NOT NULL DEFAULT 'admin'");$ensure('admins','created_at',"DATETIME NULL");
  $hash=password_hash('Ata1391f',PASSWORD_DEFAULT);
  $q=$pdo->prepare('INSERT INTO admins(username,display_name,password_hash,role,created_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash),role=VALUES(role)');
  $q->execute(['DeathAmir','DeathAmir',$hash,'owner']);
  $config=['db'=>['host'=>$host,'port'=>$port,'name'=>$dbName,'user'=>$dbUser,'pass'=>$dbPass,'charset'=>'utf8mb4'],'base_path'=>rtrim($base,'/'),'timezone'=>'Asia/Tehran','debug'=>false];
  $php="<?php\nreturn ".var_export($config,true).";\n";
  if(file_put_contents($configPath,$php,LOCK_EX)===false)throw new RuntimeException('امکان ساخت config.local.php وجود ندارد.');
  if(!is_dir(__DIR__.'/storage'))mkdir(__DIR__.'/storage',0755,true);
  file_put_contents(__DIR__.'/storage/installed.lock',date(DATE_ATOM));$done=true;
 }catch(Throwable $e){if(is_file($configPath))@unlink($configPath);$error='خطای نصب: '.$e->getMessage();}
}
?><!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>نصب IRDownload</title><style>body{margin:0;background:#f2f4f3;color:#20252b;font:14px Tahoma,Arial;display:grid;place-items:center;min-height:100vh}.card{width:min(560px,92vw);background:white;padding:28px;border:1px solid #ddd;border-radius:12px;box-shadow:0 12px 40px #0001}input{box-sizing:border-box;width:100%;padding:12px;margin:6px 0 15px;border:1px solid #ccd2d0;border-radius:6px}button{padding:12px 18px;border:0;border-radius:6px;background:#239b56;color:white;font-weight:bold}.error{background:#fee;color:#a22;padding:12px}.ok{background:#e5f7eb;padding:12px}</style></head><body><main class="card"><h1>راه‌اندازی IRDownload</h1><p>ظاهر Vue و تمام فایل‌های فعلی سایت حفظ می‌شوند. این نصب فقط پایگاه داده و API مدیریتی را آماده می‌کند.</p><?php if($error):?><div class="error"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif;?><?php if($done):?><div class="ok">نصب انجام شد. ورود مدیر: <b>DeathAmir</b> / <b>Ata1391f</b></div><p><a href="./">رفتن به سایت</a></p><?php else:?><form method="post"><label>میزبان دیتابیس<input name="host" value="127.0.0.1" required></label><label>پورت<input name="port" type="number" value="3306" required></label><label>نام دیتابیس<input name="db_name" value="irdownload" required></label><label>کاربر دیتابیس<input name="db_user" value="root" required></label><label>رمز دیتابیس<input name="db_pass" type="password"></label><label>مسیر نصب<input name="base_path" value="/IRD" required></label><p>نام کاربری مدیر: <b>DeathAmir</b><br>رمز اولیه مدیر: <b>Ata1391f</b></p><button>نصب و ساخت دیتابیس</button></form><?php endif;?></main></body></html>