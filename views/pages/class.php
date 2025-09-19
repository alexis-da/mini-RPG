<section class="container">
  <div class="grid">
    <?php foreach ($classes as $class) { ?>
      <a href="index.php?page=character&classId=<?= $class["id"] ?>">
        <article>
          <h2><?= htmlspecialchars($class["name"]) ?></h2>
        </article>
      </a>
    <?php } ?>
  </div>
</section>