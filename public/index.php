<?php
require __DIR__.'/../app/bootstrap.php';
$list=kits();
$title=setting('title','Kits de bebidas personalizados para empresas | Drinkyes');
$desc=setting('description','Presentes corporativos personalizados em Americana (SP), com entrega para todo o Brasil. Conheça os kits Drinkyes e solicite seu orçamento.');
$url=rtrim(setting('url'),'/');
$hero=setting('hero','/assets/wine.webp');
$reviews = json_decode(setting('reviews', '[]'), true) ?: [];
$phone=setting('phone');
?><!doctype html><html lang="pt-BR"><head>
<!-- Site desenvolvido por Otávio Ribeiro | https://linktr.ee/otavioribeiro07 -->
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($title)?></title><meta name="description" content="<?=h($desc)?>"><meta property="og:title" content="<?=h($title)?>"><meta property="og:description" content="<?=h($desc)?>"><meta property="og:type" content="website"><?php if($url):?><link rel="canonical" href="<?=h($url)?>/"><meta property="og:image" content="<?=h($url.$hero)?>"><?php endif;?>
<link rel="stylesheet" href="/assets/style.css"><script type="application/ld+json"><?=json_encode(array_filter(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'Drinkyes','url'=>$url,'areaServed'=>'BR','address'=>['@type'=>'PostalAddress','addressLocality'=>'Americana','addressRegion'=>'SP','addressCountry'=>'BR']]),JSON_HEX_TAG|JSON_UNESCAPED_UNICODE)?></script></head>
<body><header><a class="brand" href="#inicio"><?php if(setting('logo_dark','/assets/black.webp')):?><img src="<?=h(setting('logo_dark','/assets/black.webp'))?>" alt="Drinkyes"><?php else:?>Drinkyes<?php endif;?></a><nav aria-label="Principal"><a href="#quem-somos">Quem somos</a><a href="#ofertas">O que oferecemos</a><a href="#processo">Como funciona</a><a href="#duvidas">Dúvidas</a><a href="#kits">Kits</a></nav><a class="button" href="#orcamento">Solicitar orçamento ↗</a></header>
<main id="inicio"><section class="hero"><div><p class="eyebrow">Drinkyes · Presentes corporativos</p><h1>Presentes que levam a sua <em>marca mais longe.</em></h1><p>Kits de bebidas personalizados para empresas. De Americana, São Paulo, para clientes, equipes e parceiros em todo o Brasil.</p><a class="button" href="#orcamento">Solicitar orçamento ↗</a> <a class="under" href="#kits">Explorar os kits ↓</a></div><img src="<?=h($hero)?>" alt="Kit corporativo Drinkyes em embalagem de presente" fetchpriority="high"></section>
<?php require __DIR__.'/../app/apresentacao.php'; ?>
<section class="wrap" id="kits"><h2>Um kit para cada ocasião.</h2><div class="grid"><?php foreach($list as $kit):?><article><img loading="lazy" src="<?=h($kit['image'])?>" alt="<?=h($kit['alt'])?>"><div class="card"><small><?=h($kit['category'])?></small><h3><?=h($kit['name'])?></h3><p><?=h($kit['description'])?></p><details><summary>Ver composição</summary><p><?=h($kit['items'])?></p><p><?=h($kit['customization'])?></p><p>Pedido mínimo: <?=h($kit['minimum'] ?: $minimum)?>. Prazo: <?=h($kit['delivery'] ?: $delivery)?>.</p></details><a class="under kit" data-kit="<?=h($kit['id'])?>" href="#orcamento">Orçar este kit ↗</a></div></article><?php endforeach;?></div><p class="note">Imagens ilustrativas. Composição e disponibilidade confirmadas na proposta.</p></section>
<?php require __DIR__.'/../app/avaliacoes.php'; ?>
<section id="orcamento" class="quote"><div><h2>Vamos criar o próximo presente da sua empresa?</h2><p>Compartilhe os detalhes para receber sua proposta pelo WhatsApp.</p></div><form id="quote" data-phone="<?=h($phone)?>"><label>Seu nome<input name="nome" required autocomplete="name"></label><label>Empresa<input name="empresa" required autocomplete="organization"></label><label>Kit de interesse<select name="kit"><option value="">Quero uma sugestão</option><?php foreach($list as $k):?><option value="<?=h($k['id'])?>"><?=h($k['name'])?></option><?php endforeach;?></select></label><label>Quantidade estimada<input name="quantidade" type="number" min="1" required></label><label>Cidade de entrega<input name="cidade" required></label><label>Data desejada (opcional)<input name="data" type="date"></label><button class="button" <?=!$phone?'disabled':''?>>Continuar no WhatsApp ↗</button><?php if(!$phone):?><small>Atendimento pelo WhatsApp em configuração.</small><?php endif;?></form></section></main>
<svg class="icon-defs" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><defs>
<symbol id="i-instagram" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/></g><circle cx="17.5" cy="6.6" r="1.2" fill="currentColor"/></symbol>
<symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M3 21l1.4-5a9.3 9.3 0 1 1 3.8 3.8L3 21z" fill="none" stroke="currentColor" stroke-width="1.7"/><path fill="currentColor" d="M8.5 6.8c-.5 0-1.5.6-1.5 2.1 0 2.7 4.5 7.6 7.8 7.6 1.3 0 2.2-.8 2.3-1.8.1-.4-.1-.6-.4-.8l-1.9-.9c-.3-.1-.5-.1-.7.2l-.8 1c-1.8-.7-3.1-2-3.9-3.6l.8-1c.2-.2.2-.4.1-.7l-.9-2c-.1-.2-.4-.2-.9-.1z"/></symbol></defs></svg>
<footer class="site-footer">
  <img class="footer-logo" src="<?=h(setting('logo_gold','/assets/gold.webp'))?>" alt="Drinkyes">
  <div>Americana, SP<br><small>Entrega para todo o Brasil</small></div>
  <div class="footer-contacts">
    <?php foreach (['Instagram'=>setting('instagram'), 'WhatsApp'=>$phone ? 'https://wa.me/'.$phone : ''] as $label=>$href):
        $name=$label.($href?'':' (em breve)'); ?>
        <?php if ($href): ?><a class="social-icon" href="<?=h($href)?>" target="_blank" rel="noopener noreferrer" title="<?=h($name)?>" aria-label="<?=h($name)?>"><?php else: ?><span class="social-icon unavailable" role="img" title="<?=h($name)?>" aria-label="<?=h($name)?>"><?php endif; ?>
        <svg aria-hidden="true"><use href="#i-<?=strtolower($label)?>"/></svg>
        <?php if ($href): ?></a><?php else: ?></span><?php endif; ?>
    <?php endforeach; ?>
  </div>
  <a class="footer-credit" href="https://linktr.ee/otavioribeiro07" target="_blank" rel="noopener noreferrer">Development by Otávio Ribeiro</a>
</footer>
<a class="whatsapp-float" href="<?=h($phone ? 'https://wa.me/'.$phone : '#orcamento')?>" <?= $phone ? 'target="_blank" rel="noopener noreferrer"' : '' ?> aria-label="<?=$phone?'Conversar pelo WhatsApp':'Ver seção de orçamento'?>" title="<?=$phone?'Conversar pelo WhatsApp':'Ver seção de orçamento'?>"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></a>
<div id="metrics" hidden data-ga="<?=h(setting('ga'))?>" data-ads="<?=h(setting('ads'))?>" data-label="<?=h(setting('ads_label'))?>">Permitir medição de visitas e campanhas? <button id="accept">Permitir</button> <button id="deny">Recusar</button></div><button id="preferences" hidden>Preferências de privacidade</button><script src="/assets/site.js" defer></script></body></html>
