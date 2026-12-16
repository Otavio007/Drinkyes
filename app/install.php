<?php
if (PHP_SAPI!=='cli') exit;
require __DIR__.'/bootstrap.php';
$db->exec('CREATE TABLE IF NOT EXISTS settings(name VARCHAR(80) PRIMARY KEY,val TEXT NOT NULL)');
$db->exec('CREATE TABLE IF NOT EXISTS kits(id VARCHAR(40) PRIMARY KEY,name VARCHAR(180) NOT NULL,category VARCHAR(180),description TEXT,items TEXT,customization TEXT,image TEXT,alt TEXT,minimum TEXT,delivery TEXT,position INTEGER,visible INTEGER)');
$db->beginTransaction();
if (!setting('initialized')) {
    $q=$db->prepare('INSERT INTO kits VALUES(?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ([
        ['wine','Vinhos e celebrações','Vinhos','Para brindar conquistas e agradecer boas parcerias.','Vinho, taças e aperitivos'],
        ['cocktail','Drinks e experiências','Drinks','Um convite para preparar e compartilhar um drink especial.','Coqueteleira, dosador e copo'],
        ['coffee','Café e sem álcool','Sem álcool','Uma pausa para apreciar cafés e celebrar quem faz parte da equipe.','Prensa francesa, café e caneca']
    ] as $i=>$row) $q->execute([...$row,'Embalagem e mensagem sob consulta','/assets/'.$row[0].'.webp',$row[1].' em caixa de presente','','',$i,1]);
    putSetting('initialized','1');
}
if (!setting('admin_hash')) {
    $pass=bin2hex(random_bytes(12));
    putSetting('admin_hash',password_hash($pass,PASSWORD_DEFAULT));
}
$db->commit();
echo isset($pass)?"Senha inicial do painel: ".$pass.PHP_EOL:"Instalação pronta.".PHP_EOL;

