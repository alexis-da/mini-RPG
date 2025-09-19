<section id="hero">
  <h1>Les <?= htmlspecialchars($class['name']) ?> Sur le jeu</h1>
</section>
<section class="grid">
  <?php foreach ($chars as $char) { ?>
    <article>
      <h2><?= htmlspecialchars($char["name"]) ?></h2>
      <ul>
        <li>PV : <?= $char["pv"] ?></li>
        <li>ATK : <?= $char["atk"] ?></li>
        <li>XP : <?= $char["xp"] ?></li>
      </ul>
    </article>
  <?php } ?>
</section>