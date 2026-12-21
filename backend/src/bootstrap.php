<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
$dbFile=__DIR__.'/../data/marketplace.sqlite'; if(!is_dir(dirname($dbFile)))mkdir(dirname($dbFile),0775,true);
$pdo=new PDO('sqlite:'.$dbFile);$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$pdo->exec('CREATE TABLE IF NOT EXISTS users(id INTEGER PRIMARY KEY AUTOINCREMENT,name TEXT NOT NULL,email TEXT UNIQUE NOT NULL,password TEXT NOT NULL,token TEXT,created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
$pdo->exec('CREATE TABLE IF NOT EXISTS products(id INTEGER PRIMARY KEY,name TEXT,platform TEXT,region TEXT,category TEXT,price REAL,old_price REAL,rating REAL,image TEXT,description TEXT)');
$pdo->exec('CREATE TABLE IF NOT EXISTS offers(id INTEGER PRIMARY KEY AUTOINCREMENT,product_id INTEGER,seller TEXT,price REAL,stock INTEGER)');
$pdo->exec('CREATE TABLE IF NOT EXISTS orders(id INTEGER PRIMARY KEY AUTOINCREMENT,user_id INTEGER,total REAL,created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
$pdo->exec('CREATE TABLE IF NOT EXISTS order_items(id INTEGER PRIMARY KEY AUTOINCREMENT,order_id INTEGER,product_id INTEGER,name TEXT,price REAL,digital_key TEXT)');
if((int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn()===0){$seed=[
[1,'Cyberpunk 2077: Ultimate Edition','PC','Global','Action RPG',29.99,59.99,4.8,'https://images.unsplash.com/photo-1605899435973-ca2d1a8861cf?w=900','Explore a sprawling open-world RPG in Night City.'],
[2,'Elden Ring','PC','Europe','Action RPG',34.50,59.99,4.9,'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=900','An expansive fantasy action RPG adventure.'],
[3,'Red Dead Redemption 2','Xbox','Europe','Adventure',21.75,49.99,4.9,'https://images.unsplash.com/photo-1535223289827-42f1e9919769?w=900','An epic western adventure from Rockstar Games.'],
[4,'Baldur’s Gate 3','PC','Global','RPG',42.99,59.99,4.9,'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=900','Gather your party in a story-rich fantasy RPG.'],
[5,'EA SPORTS FC 26','PlayStation','Europe','Sports',39.99,69.99,4.5,'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=900','The latest football experience.'],
[6,'Minecraft Java & Bedrock','PC','Global','Sandbox',19.99,29.99,4.8,'https://images.unsplash.com/photo-1607513746994-51f730a44832?w=900','Build, explore and create without limits.'],
[7,'Grand Theft Auto V Premium','PC','Global','Action',14.99,29.99,4.7,'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?w=900','Experience the world of Los Santos.'],
[8,'Hogwarts Legacy','PlayStation','Europe','Adventure',24.99,59.99,4.6,'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?w=900','Discover a magical open world.'],
[9,'Steam Gift Card €20','PC','Europe','Gift card',18.90,20,4.8,'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=900','Add funds to your Steam wallet.'],
[10,'Forza Horizon 5','Xbox','Global','Racing',27.99,59.99,4.7,'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=900','Race across a vibrant open-world Mexico.'],
[11,'The Witcher 3 Complete Edition','PC','Europe','RPG',12.49,39.99,4.9,'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=900','Become a professional monster slayer.'],
[12,'God of War Ragnarök','PlayStation','Europe','Action',44.99,69.99,4.8,'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=900','Journey through Norse realms.']];$st=$pdo->prepare('INSERT INTO products VALUES(?,?,?,?,?,?,?,?,?,?)');foreach($seed as $p)$st->execute($p);$of=$pdo->prepare('INSERT INTO offers(product_id,seller,price,stock) VALUES(?,?,?,?)');foreach($seed as $p){$of->execute([$p[0],'GameHub Direct',$p[5]*0.92,50]);$of->execute([$p[0],'Digital Planet',$p[5]*0.97,18]);}}
function out($data,int $status=200):never{http_response_code($status);echo json_encode($data,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}
function body():array{return json_decode(file_get_contents('php://input'),true)??[];}
function currentUser(PDO $pdo):?array{$h=$_SERVER['HTTP_AUTHORIZATION']??'';if(!preg_match('/Bearer\s+(.+)/i',$h,$m))return null;$s=$pdo->prepare('SELECT id,name,email FROM users WHERE token=?');$s->execute([trim($m[1])]);return $s->fetch()?:null;}
function productRows(PDO $pdo,string $where='',array $args=[]):array{$s=$pdo->prepare('SELECT * FROM products '.$where);$s->execute($args);return $s->fetchAll();}
