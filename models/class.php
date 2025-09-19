<?php

function fetchClasses()
{
  $db = dbConnect();
  $sql = "SELECT * FROM class";
  $query = $db->query($sql);
  $classes = $query->fetchAll();
  return $classes;
}

function fetchClass($classId)
{
  $db = dbConnect();
  $sql = "SELECT * FROM class WHERE id = :classId";
  $query = $db->prepare($sql);
  $query->execute([
    'classId' => $classId
  ]);
  return $query->fetch();
}


function addClass($name)
{
  $db = dbConnect();
  $sql = "INSERT INTO class (name) VALUES (:name)";
  $query = $db->prepare($sql);
  $query->execute([
    'name' => $name
  ]);
}

function deleteClass($id) {
  $db = dbConnect();
  $sql = "DELETE FROM class WHERE id = :id";
  $query = $db->prepare($sql);
  $query->execute([
    'id' => $id
  ]);
}

function editClass($id, $name) {
  $db = dbConnect();
  $sql = "UPDATE class SET name = :name WHERE id = :id";
  $query = $db->prepare($sql);
  $query->execute([
    'id' => $id,
    'name' => $name
  ]);
}

