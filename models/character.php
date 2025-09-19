<?php

function fetchChars($classId)
{
  $db = dbConnect();
  $sql = "SELECT * FROM personnage WHERE id_class = :classId";
  $query = $db->prepare($sql);
  $query->execute([
    'classId' => $classId
  ]);
  return $query->fetchAll();
}

function fetchChar($id)
{
  $db = dbConnect();
  $sql = "SELECT * FROM personnage WHERE id = :id";
  $query = $db->prepare($sql);
  $query->execute([
    'id' => $id
  ]);
  return $query->fetch();
}

function fetchAllChars()
{
  $db = dbConnect();
  $sql = "SELECT * FROM personnage";
  $query = $db->query($sql);
  $classes = $query->fetchAll();
  return $classes;
}

function deleteChar($id)
{
  $db = dbConnect();
  $sql = "DELETE FROM personnage WHERE id = :id";
  $query = $db->prepare($sql);
  $query->execute([
    'id' => $id
  ]);
}

function addCharacter($name, $classId)
{
  $db = dbConnect();
  $sql = "INSERT INTO personnage (name, id_class, atk, pv, xp) VALUES (:name, :classId, :atk, :pv, :xp)";
  $query = $db->prepare($sql);
  $query->execute([
    'name' => $name,
    'classId' => $classId,
    'atk' => rand(1, 10),
    'pv' => rand(50, 100),
    'xp' => 0
  ]);
}

function editCharacter($id, $name, $atk, $pv, $xp)
{
  $db = dbConnect();
  $sql = "UPDATE personnage SET name = :name, atk = :atk, pv = :pv, xp = :xp WHERE id = :id";
  $query = $db->prepare($sql);
  $query->execute([
    'id' => $id,
    'name' => $name,
    'atk' => $atk,
    'pv' => $pv,
    'xp' => $xp
  ]);
}
