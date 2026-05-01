<?php
function getContactList($pdo) {
    return $pdo->query("SELECT id, surname, name, lastname FROM contacts ORDER BY surname, name")->fetchAll(PDO::FETCH_ASSOC);
}

function editForm($pdo, $message = null) {
    $list = getContactList($pdo);
    $editId = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : (count($list) ? $list[0]['id'] : 0);
    $row = null;
    if ($editId) {
        $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->execute([$editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    $html = '<div class="contact-list">';
    foreach ($list as $contact) {
        $initials = mb_substr($contact['name'], 0, 1) . '.' . ($contact['lastname'] ? mb_substr($contact['lastname'], 0, 1) . '.' : '');
        $fullName = htmlspecialchars($contact['surname'] . ' ' . $initials);
        $active = ($contact['id'] == $editId) ? 'current-edit' : '';
        $html .= '<a href="index.php?action=edit&edit_id=' . $contact['id'] . '" class="' . $active . '">' . $fullName . '</a> ';
    }
    $html .= '</div>';
    
    $html .= '<form method="post" action="index.php?action=edit"><input type="hidden" name="edit_id" value="' . $editId . '"><div class="column">';
    $fields = ['surname'=>'Фамилия','name'=>'Имя','lastname'=>'Отчество','gender'=>'Пол','birthdate'=>'Дата рождения','phone'=>'Телефон','address'=>'Адрес','email'=>'Email','comment'=>'Комментарий'];
    foreach ($fields as $name => $label) {
        $value = $row ? htmlspecialchars($row[$name]) : '';
        $html .= '<div class="add"><label>' . $label . '</label>';
        if ($name == 'gender') {
            $html .= '<select name="gender"><option value="мужской" ' . ($row && $row['gender']=='мужской' ? 'selected' : '') . '>мужской</option><option value="женский" ' . ($row && $row['gender']=='женский' ? 'selected' : '') . '>женский</option></select>';
        } elseif ($name == 'birthdate') {
            $html .= '<input type="date" name="birthdate" value="' . $value . '">';
        } elseif ($name == 'comment') {
            $html .= '<textarea name="comment" rows="3">' . $value . '</textarea>';
        } else {
            $html .= '<input type="text" name="' . $name . '" value="' . $value . '">';
        }
        $html .= '</div>';
    }
    if ($message) {
        $class = (strpos($message, 'обновлена') !== false) ? 'success' : 'error';
        $html .= '<div class="' . $class . '">' . htmlspecialchars($message) . '</div>';
    }
    $html .= '<button type="submit" name="submit_edit" class="form-btn">Сохранить изменения</button></div></form>';
    return $html;
}

function handleEdit($pdo) {
    if (!isset($_POST['submit_edit'])) return null;
    $id = (int)$_POST['edit_id'];
    if (!$id) return "Ошибка: не выбран ID";
    $surname = trim($_POST['surname'] ?? '');
    $name = trim($_POST['name'] ?? '');
    if (empty($surname) || empty($name)) return "Ошибка: запись не обновлена (Фамилия и Имя обязательны)";
    $sql = "UPDATE contacts SET surname=:surname, name=:name, lastname=:lastname, gender=:gender, birthdate=:birthdate, phone=:phone, address=:address, email=:email, comment=:comment WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute([
            ':id' => $id,
            ':surname' => $surname,
            ':name' => $name,
            ':lastname' => $_POST['lastname'] ?? '',
            ':gender' => $_POST['gender'] ?? 'мужской',
            ':birthdate' => $_POST['birthdate'] ?? null,
            ':phone' => $_POST['phone'] ?? '',
            ':address' => $_POST['address'] ?? '',
            ':email' => $_POST['email'] ?? '',
            ':comment' => $_POST['comment'] ?? ''
        ]);
        return "Запись обновлена";
    } catch (PDOException $e) {
        return "Ошибка: запись не обновлена";
    }
}
?>