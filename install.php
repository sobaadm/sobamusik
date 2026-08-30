<?php
require_once 'config.php';
$message='';
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `".str_replace('`','',DB_NAME)."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `".str_replace('`','',DB_NAME)."`");
    $sql=file_get_contents(__DIR__.'/db.sql');
    foreach(array_filter(array_map('trim',preg_split('/;\s*(?:\r?\n|$)/',$sql))) as $q){
        if (stripos($q,'CREATE DATABASE')===0 || stripos($q,'USE ')===0) continue;
        $pdo->exec($q);
    }
    $stmt=$pdo->prepare("SELECT id FROM admins WHERE username=?");
    $stmt->execute(['Soba12']);
    if(!$stmt->fetch()){
        $hash=password_hash('Olivia15', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admins(username,password_hash) VALUES(?,?)")->execute(['Soba12',$hash]);
    }
    if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR,0755,true);
    $message='Instalação concluída. Login: Soba12 / Olivia15. Por segurança, apague install.php agora.';
} catch(Throwable $e) { $message='Erro: '.$e->getMessage(); }
?>
<!doctype html><html lang="pt"><head><meta charset="utf-8"><title>Instalação SOBA MUSIK</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="center"><section class="card"><div class="logo">SOBA <span>MUSIK</span></div><h1>Instalação</h1><p><?=e($message)?></p><a class="btn" href="index.php">Abrir site</a></section></main></body></html>