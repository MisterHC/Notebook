<?php
function deleteList($pdo, $message = null) {
    $list = $pdo->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname, name")->fetchAll(PDO::FETCH_ASSOC);
    $html = '<div class="contact-list">';
    foreach ($list as $contact) {
        $fullName = htmlspecialchars($contact['surname'] . ' ' . $contact['name'] . ' ' . $contact['lastname']);
        $html .= '<a href="index.php?action=delete&delete_id=' . $contact['id'] . '">' . $fullName . '</a><br>';
    }
    $html .= '</div>';
    if ($message) $html .= '<div class="success">' . htmlspecialchars($message) . '</div>';
    return $html;
}

function handleDelete($pdo, $id) {
    $id = (int)$id;
    $stmt = $pdo->prepare("SELECT surname FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) return "Ошибка: запись не найдена";
    $surname = $row['surname'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    return "Запись с фамилией " . htmlspecialchars($surname) . " удалена";
}
?>