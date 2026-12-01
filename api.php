<?php
declare(strict_types=1);
$configFile=__DIR__.'/config.local.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
if(!is_file($configFile)){http_response_code(503);echo json_encode(['ok'=>false,'error'=>'سایت هنوز نصب نشده است.'],JSON_UNESCAPED_UNICODE);exit;}
$config=require $configFile;
date_default_timezone_set($config['timezone']??'Asia/Tehran');
session_name('irdownload_session');
session_set_cookie_params(['lifetime'=>0,'path'=>($config['base_path']??'/IRD').'/', 'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);
session_start();
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));
function out(array $data,int $status=200):never{http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);exit;}
function db():PDO{static $pdo=null;global $config;if($pdo===null){$d=$config['db'];$pdo=new PDO("mysql:host={$d['host']};port={$d['port']};dbname={$d['name']};charset=utf8mb4",$d['user'],$d['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}return $pdo;}
function body():array{$v=json_decode(file_get_contents('php://input'),true);return is_array($v)?$v:[];}
function admin():bool{return !empty($_SESSION['admin_id']);}
function needAdmin():void{if(!admin())out(['ok'=>false,'error'=>'برای این عملیات باید وارد پنل مدیریت شوید.'],401);}
function csrf():void{if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals((string)($_SESSION['csrf']??''),(string)($_SERVER['HTTP_X_CSRF_TOKEN']??'')))out(['ok'=>false,'error'=>'نشست امنیتی منقضی شده؛ صفحه را تازه‌سازی کنید.'],419);}
function slugify(string $s):string{$s=trim(strtolower($s));$s=preg_replace('/[^\pL\pN]+/u','-',$s)??'';return trim($s,'-')?:'item-'.bin2hex(random_bytes(3));}
function all(string $sql,array $p=[]):array{$q=db()->prepare($sql);$q->execute($p);return $q->fetchAll();}
function one(string $sql,array $p=[]):?array{$q=db()->prepare($sql);$q->execute($p);$r=$q->fetch();return $r?:null;}
function execq(string $sql,array $p=[]):int{$q=db()->prepare($sql);$q->execute($p);return $q->rowCount();}
$action=$_GET['action']??'bootstrap';$data=body();
try{
 if($action==='bootstrap'){
  $games=all('SELECT g.*,DATE_FORMAT(g.created_at,"%Y/%m/%d") AS date FROM games g WHERE g.published=1 ORDER BY g.updated_at DESC,g.id DESC');
  foreach($games as &$g){$g['views']=(string)$g['views'];$g['downloads']=(string)$g['downloads'];$g['featured']=(bool)$g['featured'];$g['image']=$g['image']?:null;$g['parts']=json_decode($g['parts']?:'[]',true)?:[];$g['downloadUrl']=$g['parts'][0]['url']??'#';}unset($g);
  $comments=all('SELECT id,game_slug AS slug,name,text,rating,admin,role,hidden,DATE_FORMAT(created_at,"%Y/%m/%d") AS date FROM comments WHERE hidden=0 ORDER BY created_at DESC');
  $pages=all('SELECT slug,title,html,DATE_FORMAT(updated_at,"%Y/%m/%d") AS updated FROM pages WHERE published=1 ORDER BY updated_at DESC');
  $categories=array_column(all('SELECT name FROM categories ORDER BY sort_order,name'),'name');
  $announcements=all('SELECT id,title,message,url,active FROM announcements WHERE active=1 AND (starts_at IS NULL OR starts_at<=NOW()) AND (ends_at IS NULL OR ends_at>=NOW()) ORDER BY id DESC LIMIT 3');
  $topics=admin()?all('SELECT id,title,category,author,status,body,created_at,locked FROM forum_topics ORDER BY id DESC'):all("SELECT id,title,category,author,status,body,created_at,locked FROM forum_topics WHERE status='approved' ORDER BY id DESC");
  foreach($topics as &$topic){$topic['replies']=all('SELECT id,author,body,created_at FROM forum_replies WHERE topic_id=? ORDER BY id',[$topic['id']]);}unset($topic);
  out(['ok'=>true,'csrf'=>$_SESSION['csrf'],'games'=>$games,'comments'=>$comments,'pages'=>$pages,'categories'=>$categories,'announcements'=>$announcements,'forum_topics'=>$topics,'logged_in'=>admin()]);
 }
 csrf();
 if($action==='login'){
  $u=trim((string)($data['username']??''));$p=(string)($data['password']??'');
  $a=one('SELECT id,username,password_hash,role FROM admins WHERE username=?',[$u]);
  if(!$a||!password_verify($p,$a['password_hash']))out(['ok'=>false,'error'=>'نام کاربری یا رمز عبور اشتباه است.'],401);
  session_regenerate_id(true);$_SESSION['admin_id']=(int)$a['id'];$_SESSION['admin_username']=$a['username'];$_SESSION['admin_role']=$a['role'];$_SESSION['csrf']=bin2hex(random_bytes(32));
  out(['ok'=>true,'username'=>$a['username'],'csrf'=>$_SESSION['csrf']]);
 }
 if($action==='logout'){$_SESSION=[];session_destroy();out(['ok'=>true]);}
 if($action==='add_comment'){
  $slug=(string)($data['slug']??'');$text=trim((string)($data['text']??''));if($text==='')out(['ok'=>false,'error'=>'متن دیدگاه خالی است.'],422);
  execq('INSERT INTO comments(game_slug,name,text,rating,admin,role,hidden,created_at) VALUES(?,?,?,?,0,"",0,NOW())',[$slug,trim((string)($data['name']??'کاربر مهمان')),$text,max(1,min(5,(int)($data['rating']??5)))]);
  out(['ok'=>true]);
 }
 if($action==='create_topic'){
  $title=trim((string)($data['title']??''));$text=trim((string)($data['text']??''));if($title===''||$text==='')out(['ok'=>false,'error'=>'عنوان و متن موضوع الزامی است.'],422);
  execq('INSERT INTO forum_topics(title,category,author,body,status,locked,created_at) VALUES(?,?,?,?, "pending",0,NOW())',[$title,trim((string)($data['category']??'عمومی')),trim((string)($data['author']??'کاربر مهمان')),$text]);out(['ok'=>true]);
 }
 if($action==='reply_topic'){
  $id=(int)($data['topic_id']??0);$text=trim((string)($data['text']??''));$topic=one('SELECT id,status,locked FROM forum_topics WHERE id=?',[$id]);
  if(!$topic||$topic['status']!=='approved'||(int)$topic['locked']===1)out(['ok'=>false,'error'=>'این موضوع قابل پاسخ‌گویی نیست.'],403);
  if($text==='')out(['ok'=>false,'error'=>'متن پاسخ خالی است.'],422);
  execq('INSERT INTO forum_replies(topic_id,author,body,created_at) VALUES(?,?,?,NOW())',[$id,trim((string)($data['author']??'کاربر مهمان')),$text]);out(['ok'=>true]);
 }
 needAdmin();
 if($action==='save_game'){
  $name=trim((string)($data['name']??''));$category=trim((string)($data['category']??''));$title=trim((string)($data['title']??''));
  if($name===''||$category==='')out(['ok'=>false,'error'=>'نام بازی و دسته‌بندی الزامی است.'],422);
  execq('INSERT IGNORE INTO categories(name,slug,sort_order) VALUES(?,?,0)',[$category,slugify($category)]);
  $slug=trim((string)($data['slug']??''))?:slugify($name);$old=one('SELECT id FROM games WHERE slug=?',[$slug]);
  $values=[$title?:('دانلود بازی '.$name.' برای کامپیوتر'),$name,$slug,$category,trim((string)($data['platform']??'Windows')),trim((string)($data['size']??'نامشخص')),trim((string)($data['version']??'نامشخص')),(float)($data['rating']??0),trim((string)($data['excerpt']??'')),trim((string)($data['description']??'')),trim((string)($data['image']??'')),trim((string)($data['requirements']??'')),trim((string)($data['install_guide']??'')),json_encode($data['parts']??[],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),!empty($data['featured'])?1:0];
  if($old)execq('UPDATE games SET title=?,name=?,slug=?,category=?,platform=?,size=?,version=?,rating=?,excerpt=?,description=?,image=?,requirements=?,install_guide=?,parts=?,featured=?,updated_at=NOW() WHERE id=?',[...$values,$old['id']]);
  else execq('INSERT INTO games(title,name,slug,category,platform,size,version,rating,excerpt,description,image,requirements,install_guide,parts,featured,published,views,downloads,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,0,0,NOW(),NOW())',$values);
  out(['ok'=>true,'slug'=>$slug]);
 }
 if($action==='delete_game'){execq('DELETE FROM games WHERE slug=?',[(string)($data['slug']??'')]);out(['ok'=>true]);}
 if($action==='save_page'){
  $title=trim((string)($data['title']??''));$slug=trim((string)($data['slug']??''))?:slugify($title);$html=(string)($data['html']??'');
  if($title===''||trim($html)==='')out(['ok'=>false,'error'=>'عنوان و محتوای صفحه الزامی است.'],422);
  $html=preg_replace('/<\s*(script|style|iframe|object|embed)[^>]*>[\s\S]*?<\s*\/\s*\1\s*>/i','',$html)??'';
  $html=preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i','',$html)??'';
  $html=preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[\s\S]*?\2/i','$1="#"',$html)??'';
  if(one('SELECT id FROM pages WHERE slug=?',[$slug]))execq('UPDATE pages SET title=?,html=?,published=1,updated_at=NOW() WHERE slug=?',[$title,$html,$slug]);
  else execq('INSERT INTO pages(slug,title,html,published,created_at,updated_at) VALUES(?,?,?,1,NOW(),NOW())',[$slug,$title,$html]);
  out(['ok'=>true,'page'=>['slug'=>$slug,'title'=>$title]]);
 }
 if($action==='delete_page'){execq('DELETE FROM pages WHERE slug=?',[(string)($data['slug']??'')]);out(['ok'=>true]);}
 if($action==='add_admin_comment'){
  $slug=(string)($data['slug']??'');$text=trim((string)($data['text']??''));$manager=trim((string)($data['manager']??$_SESSION['admin_username']));if($text==='')out(['ok'=>false,'error'=>'متن پیام خالی است.'],422);
  execq('INSERT INTO comments(game_slug,name,text,rating,admin,role,hidden,created_at) VALUES(?,?,?,5,1,?,0,NOW())',[$slug,$manager,$text,$_SESSION['admin_role']??'مدیر سایت']);out(['ok'=>true]);
 }
 if($action==='save_announcement'){
  $title=trim((string)($data['title']??''));$message=trim((string)($data['message']??''));if($title===''||$message==='')out(['ok'=>false,'error'=>'عنوان و متن اعلان الزامی است.'],422);
  execq('UPDATE announcements SET active=0');execq('INSERT INTO announcements(title,message,url,active,created_at) VALUES(?,?,?,1,NOW())',[$title,$message,trim((string)($data['url']??''))]);out(['ok'=>true]);
 }
 if($action==='delete_announcement'){execq('DELETE FROM announcements WHERE id=?',[(int)($data['id']??0)]);out(['ok'=>true]);}
 if($action==='moderate_topic'){$status=in_array(($data['status']??''),['approved','hidden','pending'],true)?$data['status']:'pending';execq('UPDATE forum_topics SET status=? WHERE id=?',[$status,(int)($data['id']??0)]);out(['ok'=>true]);}
 if($action==='delete_topic'){execq('DELETE FROM forum_topics WHERE id=?',[(int)($data['id']??0)]);out(['ok'=>true]);}
 out(['ok'=>false,'error'=>'عملیات ناشناخته است.'],404);
}catch(Throwable $e){error_log('IRDownload API: '.$e->getMessage());out(['ok'=>false,'error'=>'خطای داخلی سرور.'],500);}
