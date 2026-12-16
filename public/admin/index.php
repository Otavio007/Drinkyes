<?php
require __DIR__.'/../../app/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
session_set_cookie_params(['httponly'=>true,'secure'=>isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Lax']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
function token(){echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';}
$general=['instagram'=>'Link do Instagram (https://www.instagram.com/perfil/)','phone'=>'WhatsApp com código do país e DDD','minimum'=>'Pedido mínimo geral','delivery'=>'Prazo geral','title'=>'Título para o Google','description'=>'Descrição da página','url'=>'Domínio público (https://...)','ga'=>'ID do Google Analytics (G-...)','ads'=>'ID do Google Ads (AW-...)','ads_label'=>'Rótulo de conversão do Ads'];
$fields=['name'=>'Nome','category'=>'Categoria','description'=>'Descrição','items'=>'Itens inclusos','customization'=>'Personalização','alt'=>'Descrição da foto','minimum'=>'Pedido mínimo específico','delivery'=>'Prazo específico','position'=>'Ordem na vitrine'];
$error='';
try {
 if ($_SERVER['REQUEST_METHOD']==='POST'){
    if (!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')) throw new RuntimeException('Atualize a página e tente novamente.');
    $action=$_POST['action']??'';
    if ($action==='login'){
        if (!password_verify($_POST['password']??'',setting('admin_hash'))) {usleep(500000);throw new RuntimeException('Senha incorreta.');}
        session_regenerate_id(true);
        $_SESSION['admin']=true;
    } elseif (empty($_SESSION['admin'])) throw new RuntimeException('Entre no painel.');
    elseif ($action==='logout') {$_SESSION=[];session_destroy();}
    elseif ($action==='reviews'){
        $reviews = [];
        for ($i = 0; $i < 3; $i++) {
            $entry = $_POST['reviews'][$i] ?? [];
            $name = trim($entry['name'] ?? '');
            $comment = trim($entry['comment'] ?? '');
            if ($name === '' && $comment === '') continue;
            $rating = (int)($entry['rating'] ?? 0);
            if ($name === '' || $comment === '' || mb_strlen($name)>80 || mb_strlen($comment)>400 || $rating<1 || $rating>5) {
                throw new RuntimeException('Confira o nome, o depoimento e a nota da avaliação '.($i+1).'.');
            }
            $reviews[] = compact('name','comment','rating');
        }
        putSetting('reviews', json_encode($reviews, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
    elseif ($action==='settings'){
        $values=[];
        foreach ($general as $key=>$caption) $values[$key]=trim($_POST[$key]??'');
        $values['phone']=preg_replace('/[\s()+-]/','',$values['phone']);
        foreach (['instagram'=>'~^https://(?:www\.)?instagram\.com/[a-z0-9._]+/?$~i','phone'=>'/^\d{10,15}$/','url'=>'~^https://[a-z0-9.-]+/?$~i','ga'=>'/^G-[A-Z0-9]+$/','ads'=>'/^AW-\d+$/','ads_label'=>'/^[a-zA-Z0-9_-]+$/'] as $key=>$pattern)
            if ($values[$key]!=='' && !preg_match($pattern,$values[$key])) throw new RuntimeException('Confira o campo '.$general[$key].'.');
        foreach(['hero','logo_dark','logo_gold'] as $key) $values[$key]=photo($key,setting($key));
        $db->beginTransaction();
        foreach($values as $key=>$value) putSetting($key,$value);
        $db->commit();
    } elseif ($action==='kit'){
        $id=$_POST['id']?:bin2hex(random_bytes(8));
        $q=$db->prepare('SELECT image FROM kits WHERE id=?');$q->execute([$id]);
        $row=[];
        foreach($fields as $key=>$caption) $row[$key]=trim($_POST[$key]??'');
        if ($row['name']==='' || mb_strlen($row['name'])>180 || mb_strlen($row['category'])>180) throw new RuntimeException('Confira o nome e a categoria (até 180 caracteres).');
        $row['position']=(int)$row['position'];
        $row['image']=photo('image',$q->fetchColumn()?:'/assets/box.webp');
        $row['id']=$id;$row['visible']=isset($_POST['visible'])?1:0;
        $cols=implode(',',array_keys($row));
        $db->prepare('REPLACE INTO kits('.$cols.') VALUES('.implode(',',array_fill(0,count($row),'?')).')')->execute(array_values($row));
    }
    header('Location: /admin/?salvo=1',true,303);exit;
 }
} catch(RuntimeException $e){if($db->inTransaction())$db->rollBack();$error=$e instanceof PDOException?'Falha ao salvar os dados.':$e->getMessage();}
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Painel Drinkyes</title><link rel="stylesheet" href="/assets/style.css"></head><body><main class="panel"><h1>Painel Drinkyes</h1><p><a href="/">Ver página pública ↗</a></p><?php if($error):?><p role="alert"><?=h($error)?></p><?php endif;if(empty($_SESSION['admin'])):?><form method="post"><?php token();?><input type="hidden" name="action" value="login"><label>Senha<input type="password" autocomplete="current-password" name="password" required></label><button>Entrar</button></form><?php else:if(isset($_GET['salvo'])):?><p role="status">Alterações confirmadas.</p><?php endif;?><section><h2>Catálogo de kits</h2><?php foreach(array_merge([[]],kits(true)) as $kit):?><details><summary><?=h($kit? $kit['name'].($kit['visible']?'':' · oculto'):'Cadastrar novo kit')?></summary><form class="adminform" method="post" enctype="multipart/form-data"><?php token();?><input type="hidden" name="action" value="kit"><input type="hidden" name="id" value="<?=h($kit['id']??'')?>"><?php foreach($fields as $k=>$caption):?><label><?=h($caption)?><input name="<?=h($k)?>" value="<?=h($kit[$k]??'')?>" <?=$k==='name'?'required maxlength="180"':''?> <?=$k==='position'?'type="number"':''?>></label><?php endforeach;?><label>Foto do kit<input type="file" accept="image/png,image/jpeg,image/webp" name="image"></label><label>Mostrar na vitrine<input type="checkbox" name="visible" <?=($kit['visible']??1)?'checked':''?>></label><button>Salvar kit</button></form></details><?php endforeach;?></section>
<section>
<h2>Avaliações de clientes</h2>
<p>Preencha até três avaliações autorizadas. Para retirar uma, apague o nome e o depoimento e salve.</p>
<form method="post">
<?php token(); $reviews = $_POST['reviews'] ?? json_decode(setting('reviews','[]'), true); ?>
<input type="hidden" name="action" value="reviews">
<?php for ($i=0; $i<3; $i++): $item = $reviews[$i] ?? []; ?>
<fieldset class="review-editor">
<legend>Avaliação <?=$i+1?></legend>
<label>Nome ou empresa<input maxlength="80" name="reviews[<?=$i?>][name]" value="<?=h($item['name'] ?? '')?>"></label>
<label>Nota<select name="reviews[<?=$i?>][rating]">
<?php foreach(range(5,1) as $score): ?>
<option value="<?=$score?>" <?=($item['rating'] ?? 5)==$score?'selected':''?>><?=$score?> de 5</option>
<?php endforeach; ?>
</select></label>
<label>Depoimento<textarea rows="3" maxlength="400" name="reviews[<?=$i?>][comment]"><?=h($item['comment'] ?? '')?></textarea></label>
</fieldset>
<?php endfor; ?>
<button>Salvar avaliações</button>
</form>
</section>
<section><h2>Configurações do site</h2><form class="adminform" method="post" enctype="multipart/form-data"><?php token();?><input type="hidden" name="action" value="settings"><?php foreach($general as $k=>$caption):?><label><?=h($caption)?><input name="<?=h($k)?>" value="<?=h(setting($k))?>"></label><?php endforeach;foreach(['hero'=>'Foto principal','logo_dark'=>'Logo para fundo claro','logo_gold'=>'Logo para fundo escuro'] as $k=>$caption):?><label><?=h($caption)?><input type="file" accept="image/png,image/jpeg,image/webp" name="<?=h($k)?>"></label><?php endforeach;?><button>Salvar configurações</button></form></section><form method="post"><?php token();?><input type="hidden" name="action" value="logout"><button>Sair</button></form><?php endif;?></main></body></html>
