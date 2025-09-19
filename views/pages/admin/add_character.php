<section class="container">
  <h1>Ajouter un personnage</h1>
  <form action="" method="post">
    <label for="name">Nom du personnage</label>
    <div class="grid">
      <input type="text" name="name" id="name" required>
      <select name="classId" id="classId">
        <?php foreach ($classes as $class) { ?>
          <option name="classId" value="<?= $class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
        <?php } ?>
      </select>
      <input type="submit" value="Enregistrer">
    </div>
  </form>
</section>