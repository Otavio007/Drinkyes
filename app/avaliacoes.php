<?php if ($reviews): ?>
<section class="wrap reviews" id="avaliacoes" aria-labelledby="reviews-title">
    <h2 id="reviews-title">O que dizem nossos clientes</h2>
    <div class="reviews-grid">
        <?php foreach ($reviews as $review): ?>
        <figure>
            <span role="img" aria-label="<?= (int)$review['rating'] ?> de 5 estrelas"><?=str_repeat('★', $review['rating']).str_repeat('☆', 5-$review['rating'])?></span>
            <blockquote>“<?=h($review['comment'])?>”</blockquote>
            <figcaption><?=h($review['name'])?></figcaption>
        </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
