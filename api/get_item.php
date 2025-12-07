<?php
header('Content-Type: application/json; charset=utf-8');

// шлях до data/items.json
$file = __DIR__ . '/data/items.json';
$items = [];
if(file_exists($file)){
  $txt = file_get_contents($file);
  $items = json_decode($txt, true) ?: [];
}
echo json_encode($items, JSON_UNESCAPED_UNICODE);