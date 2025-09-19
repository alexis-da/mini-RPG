<section id="form-edit">
  <h1>Editer la class <?= htmlspecialchars($class['name']) ?></h1>

  <form action="" method="post">
    <label for="name">Nom de la class</label>
    <div class="grid">
      <input type="text" name="name" id="name" value="<?= htmlspecialchars($class['name']) ?>" required>
      <input type="submit" value="Mettre à jour">
    </div>
  </form>

</section>