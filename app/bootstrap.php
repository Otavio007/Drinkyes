<?php
declare(strict_types=1);
$config = is_file(__DIR__.'/config.php') ? require __DIR__.'/config.php' : [];
$db = new PDO($config['dsn'] ?? 'sqlite:'.__DIR__.'/drinkyes.sqlite', $config['user'] ?? null, $config['password'] ?? null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE,'UTF-8'); }
function setting(string $key, string $default=''): string {
    global $db;
    $q=$db->prepare('SELECT val FROM settings WHERE name=?');
    $q->execute([$key]);
    $v=$q->fetchColumn();
    return $v===false || $v==='' ? $default : $v;
}
function putSetting(string $key,string $val): void {
    global $db;
    $db->prepare('REPLACE INTO settings(name,val) VALUES(?,?)')->execute([$key,$val]);
}
function kits(bool $all=false): array {
    global $db;
    return $db->query('SELECT * FROM kits '.($all?'':'WHERE visible=1').' ORDER BY position,name')->fetchAll();
}
function photo(string $field,string $fallback):string {
    if (($_FILES[$field]['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return $fallback;
    $f=$_FILES[$field];
    if ($f['error']!==UPLOAD_ERR_OK || $f['size']>5000000) throw new RuntimeException('Envie uma imagem de até 5 MB.');
    $info=@getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP],true) || $info[0]*$info[1]>12000000) throw new RuntimeException('Use JPG, PNG ou WebP com até 12 megapixels.');
    $im=@imagecreatefromstring(file_get_contents($f['tmp_name']));
    if (!$im) throw new RuntimeException('Imagem inválida.');
    $width=min(1600,imagesx($im));
    $im=imagescale($im,$width);
    $path='/assets/'.bin2hex(random_bytes(16)).'.webp';
    if (!imagewebp($im,dirname(__DIR__).'/public'.$path,84)) throw new RuntimeException('Falha ao salvar imagem.');
    return $path;
}

