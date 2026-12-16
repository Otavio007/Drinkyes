<?php
$minimum = trim(setting('minimum')) ?: '5 unidades';
$delivery = trim(setting('delivery')) ?: '5 a 10 dias úteis';
$services = [
    'Kits prontos personalizados' => 'Escolha um kit do catálogo e nós aplicamos a marca da sua empresa.',
    'Kits sob medida' => 'Você define o tema, as peças e o orçamento. Nós montamos o kit.',
    'Peças com a sua marca' => 'Personalizamos taças, copos, xícaras e utensílios.',
    'Itens exclusivos e estoque próprio' => 'Importamos e mantemos em estoque uma seleção de produtos exclusivos.',
    'Embalagem para presente' => 'Cada kit chega embalado e pronto para entregar.',
];
$serviceIcons = [
    'M3 8h18v4H3z M5 12v9h14v-9 M12 8v13 M12 8C3 8 5 1 8 3c2 1 3 3 4 5C21 8 19 1 16 3c-2 1-3 3-4 5Z',
    'M3 6h5m4 0h9M3 12h11m4 0h3M3 18h3m4 0h11 M8 6a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M14 12a2 2 0 1 0 4 0 2 2 0 1 0-4 0 M6 18a2 2 0 1 0 4 0 2 2 0 1 0-4 0',
    'M5 3h11l1 6a6.5 6.5 0 0 1-13 0L5 3Z M10.5 15.5V21 M6 21h9 M4 9q3-2 6 0t7 0 M20 2v4m-2-2h4',
    'M3 7l9-5 9 5v10l-9 5-9-5Z M3 7l9 5 9-5 M12 12v10 M7.5 4.5l9 5v4',
    'M5 7h14l2 14H3L5 7Z M8 9V6a4 4 0 0 1 8 0v3 M12 12l1 2 2 1-2 1-1 2-1-2-2-1 2-1Z',
];
$steps = [
    'Você conta o que precisa' => 'Informe a ocasião, a quantidade e o orçamento disponível.',
    'Enviamos a proposta' => 'Você recebe sugestões de kits e uma prévia da personalização.',
    'Você aprova' => 'Fazemos os ajustes que você pedir antes de iniciar a produção.',
    'Produzimos e entregamos' => 'Montamos os kits e enviamos para o endereço combinado.',
];
$questions = [
    'Qual o pedido mínimo?' => "Para kits personalizados, o pedido mínimo é de $minimum.",
    'Como funciona a personalização?' => 'Envie sua marca e indique as peças que deseja personalizar. Você recebe uma prévia para aprovar antes da produção.',
    'Qual o prazo de entrega?' => "O prazo estimado é de $delivery. Confirmamos a data na proposta conforme a quantidade, a personalização e o destino.",
    'Entregam para todo o Brasil?' => 'Sim. Enviamos de Americana, em São Paulo, para todo o Brasil.',
    'Os produtos são exclusivos?' => 'Parte da seleção é exclusiva da Drinkyes. Também podemos montar uma combinação sob medida para a sua empresa.',
    'Emitem nota fiscal?' => 'Informe o CNPJ da sua empresa ao solicitar o orçamento para confirmar os dados de faturamento e a emissão da nota fiscal.',
];
?>
<section class="wrap introduction" id="quem-somos">
    <div class="intro-copy">
        <h2>Quem somos</h2>
        <p>A Drinkyes é especializada em bebidas, de vinhos e drinks a cafés, chás e sucos. Importamos peças exclusivas e mantemos estoque próprio em Americana, SP. Na hora de montar cada presente, escolhemos acessórios que combinam com a bebida e com a ocasião.</p>
    </div>
    <dl class="figures">
        <div><dt>Kits de presente entregues</dt><dd>+500</dd></div>
        <div><dt>Pedido mínimo personalizado</dt><dd><?=h($minimum === '5 unidades' ? '5 un.' : $minimum)?></dd></div>
        <div><dt><?=$delivery === '5 a 10 dias úteis' ? 'Dias úteis de prazo' : 'Prazo estimado'?></dt><dd><?=h($delivery === '5 a 10 dias úteis' ? '5 a 10' : $delivery)?></dd></div>
        <div><dt>Entregas em todo o país</dt><dd>Brasil</dd></div>
        <div><dt>Bebidas com ou sem álcool</dt><dd>Todas</dd></div>
    </dl>
</section>
<section class="wrap information offers" id="ofertas">
    <div><h2>O que oferecemos</h2><p>Do kit pronto ao projeto sob medida.</p></div>
    <dl class="service-list">
        <?php $iconIndex = 0; foreach ($services as $name => $description): ?>
            <div>
                <dt>
                    <svg aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="<?=h($serviceIcons[$iconIndex++])?>"/>
                    </svg>
                    <?=h($name)?>
                </dt>
                <dd><?=h($description)?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>
<section class="dark" id="processo">
    <h2>Como funciona</h2>
    <ol class="timeline" role="list">
        <?php $number = 0; foreach ($steps as $name => $description): ?>
            <li><span class="step-dot" aria-hidden="true"><?=sprintf('%02d', ++$number)?></span>
                <div><h3><?=h($name)?></h3><p><?=h($description)?></p></div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
<section class="wrap information questions" id="duvidas">
    <h2>Perguntas frequentes</h2>
    <div>
        <?php foreach ($questions as $question => $answer): ?>
            <details><summary><?=h($question)?></summary><p><?=h($answer)?></p></details>
        <?php endforeach; ?>
    </div>
</section>
