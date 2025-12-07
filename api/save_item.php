<?php
header('Content-Type: application/json; charset=utf-8');

// шлях до папки data
$folder = __DIR__ . '/data';
$file = $folder . '/items.json';

// Прочитати raw JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if(!$data){
    echo json_encode(['success'=>false,'message'=>'No JSON received']);
    exit;
}

// створити папку data, якщо нема
if(!is_dir($folder)){
    mkdir($folder, 0755, true);
}

// читаємо існуючий файл
$items = [];
if(file_exists($file)){
    $txt = file_get_contents($file);
    $items = json_decode($txt, true) ?: [];
}

// визначаємо дію
$action = $data['action'] ?? 'add'; // за замовчуванням add

if($action === 'add'){
    $title = trim(strip_tags($data['title'] ?? ''));
    $content = trim(strip_tags($data['content'] ?? ''));

    if($title === '' || $content === ''){
        echo json_encode(['success'=>false,'message'=>'Title and content required']);
        exit;
    }

    $items[] = [
        'title' => $title,
        'text' => $content,
        'created' => date('c')
    ];

    $saved = file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));

    echo json_encode(['success' => $saved !== false]);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Unknown action']);