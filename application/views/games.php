<section class="games-section" style="padding-top:180px;"><div class="container"><span class="section-label">OUR COLLECTION</span><h1 class="mt-3 mb-5">OUR <span style="color:#8b5cf6;">GAMES</span></h1><div class="row g-4">
<?php foreach ($games as $game): ?>
<div class="col-lg-4 col-md-6"><a href="<?= base_url('games/'.$game->id); ?>" class="text-decoration-none"><div class="game-card" style="height:450px;"><img src="<?= html_escape($game->image); ?>" alt="<?= html_escape($game->title); ?>"><div class="game-info"><span class="game-type"><?= strtoupper(html_escape($game->genre)); ?></span><h3><?= html_escape($game->title); ?></h3><p><?= html_escape($game->description); ?></p></div></div></a></div>
<?php endforeach; ?>
</div></div></section>
