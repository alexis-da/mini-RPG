<?php var_dump($chars) ?></var>

<h1>Dashboard</h1>
<section class="grid">
  <ul>
    <?php foreach ($classes as $class) { ?>
      <li class="grid">
        <?= htmlspecialchars($class["name"]) ?>
        <a href="index.php?page=admin/edit_class&classId=<?= $class['id'] ?>" role="button">Editer</a>
        <form action="" method="post">
          <input type="hidden" name="id_class" value="<?= $class['id'] ?>">
          <input type="submit" value="Supprimer">
        </form>
      </li>
    <?php } ?>
  </ul>
  <ul>
    <?php foreach ($chars as $char) { ?>
      <li class="grid">
        <?= htmlspecialchars($char["name"]) ?>
        <a href="index.php?page=admin/edit_character&characterId=<?= $char['id'] ?>" role="button">Editer</a>
        <form action="" method="post">
          <input type="hidden" name="id_char" value="<?= $char['id'] ?>">
          <input type="submit" value="Supprimer">
        </form>
      </li>
    <?php } ?>
  </ul>
</section>
<a href="index.php?page=admin/add" role="button">Ajouter</a>