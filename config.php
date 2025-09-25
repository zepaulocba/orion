<?php
declare(strict_types=1);
session_start();

const DB_DSN  = 'mysql:host=localhost;dbname=orion_auth;charset=utf8mb4';
const DB_USER = 'orion_app';
const DB_PASS = '@Orion_Robotics_2025#';

function db(): PDO {@Orion_Robotics_2025#
  static $pdo;
  if (!$pdo) {
    $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
  }
  return $pdo;
}
