<?php
require_once 'config.php';
require_once 'menu.php';
require_once 'viewer.php';
require_once 'add.php';
require_once 'edit.php';
require_once 'delete.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'view';
if (!in_array($action, ['view','add','edit','delete'])) $action = 'view';

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$content = '';
$message = '';

switch ($action) {
    case 'view':
        $content = showContacts($pdo, $sort, $page);
        break;
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $message = handleAdd($pdo);
        $content = addForm($message);
        break;
    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $message = handleEdit($pdo);
        $content = editForm($pdo, $message);
        break;
    case 'delete':
        if (isset($_GET['delete_id'])) $message = handleDelete($pdo, $_GET['delete_id']);
        $content = deleteList($pdo, $message);
        break;
}

$menuHtml = generateMenu($action);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Записная книжка</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">
        <img src="мос политех.jpg" alt="МосПолитех">
    </div>
    <div class="title">📖 Записная книжка</div>
    <div style="width: 70px;"></div>
</header>

<main>
    <?php echo $menuHtml; ?>
    <div class="dynamic-card">
        <?php echo $content; ?>
    </div>
</main>

<footer>
    задание для самостоятельно работы
</footer>
</body>
</html>