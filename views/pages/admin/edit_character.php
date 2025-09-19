<section id="form-edit">
  <h1>Editer le personnage <?= htmlspecialchars($char['name']) ?></h1>

  <form action="" method="post">
    <label for="name">Nom du personnage</label>
    <div class="grid">
      <input type="text" name="name" id="name" value="<?= htmlspecialchars($char['name']) ?>" required>
      <input type="text" name="atk" id="atk" value="<?= $char['atk'] ?>" required>
      <input type="text" name="pv" id="pv" value="<?= $char['pv'] ?>" required>
      <input type="text" name="xp" id="xp" value="<?= $char['xp'] ?>" required>
      <input type="submit" value="Mettre à jour">
    </div>
  </form>

</section>