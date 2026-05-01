<?php
function addForm($message = null) {
    $html = '<form method="post" action="index.php?action=add"><div class="column">';
    $fields = [
        'surname' => 'Фамилия',
        'name' => 'Имя',
        'lastname' => 'Отчество',
        'gender' => 'Пол',
        'birthdate' => 'Дата рождения',
        'phone' => 'Телефон',
        'address' => 'Адрес',
        'email' => 'Email',
        'comment' => 'Комментарий'
    ];
    foreach ($fields as $name => $label) {
        $html .= '<div class="add"><label>' . $label . '</label>';
        if ($name == 'gender') {
            $html .= '<select name="gender"><option value="мужской">мужской</option><option value="женский">женский</option></select>';
        } elseif ($name == 'birthdate') {
            $html .= '<input type="date" name="birthdate">';
        } elseif ($name == 'comment') {
            $html .= '<textarea name="comment" rows="3"></textarea>';
        } else {
            $html .= '<input type="text" name="' . $name . '">';
        }
        $html .= '</div>';
    }
    if ($message) {
        $class = (strpos($message, 'добавлена') !== false) ? 'success' : 'error';
        $html .= '<div class="' . $class . '">' . htmlspecialchars($message) . '</div>';
    }
    $html .= '<button type="submit" name="submit_add" class="form-btn">Добавить</button></div></form>';
    return $html;
}

function handleAdd($pdo) {
    if (!isset($_POST['submit_add'])) return null;
    $surname = trim($_POST['surname'] ?? '');
    $name = trim($_POST['name'] ?? '');
    if (empty($surname) || empty($name)) {
        return "Ошибка: запись не добавлена (Фамилия и Имя обязательны)";
    }
    $sql = "INSERT INTO contacts (surname, name, lastname, gender, birthdate, phone, address, email, comment) 
            VALUES (:surname, :name, :lastname, :gender, :birthdate, :phone, :address, :email, :comment)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute([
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
        return "Запись добавлена";
    } catch (PDOException $e) {
        return "Ошибка: запись не добавлена";
    }
}
?>