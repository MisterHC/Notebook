<?php
function showContacts($pdo, $sort, $page, $itemsPerPage = 10) {
    $allowedSort = ['id', 'surname', 'birthdate'];
    if (!in_array($sort, $allowedSort)) $sort = 'id';
    $offset = ($page - 1) * $itemsPerPage;
    
    // Общее количество записей
    $total = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $totalPages = ceil($total / $itemsPerPage);
    
    $sql = "SELECT id, surname, name, lastname, gender, birthdate, phone, email 
            FROM contacts ORDER BY $sort LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $itemsPerPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $html = '<table border="1" cellpadding="5" cellspacing="0">';
    $html .= '<tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Дата рождения</th><th>Телефон</th><th>Email</th></tr>';
    foreach ($rows as $row) {
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['id']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['surname']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['name']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['lastname']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['gender']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['birthdate']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['phone']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['email']) . '</td>';
        $html .= '</tr>';
    }
    $html .= '</table>';
    
    // Пагинация
    if ($totalPages > 1) {
        $html .= '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $active = ($i == $page) ? 'class="active"' : '';
            $html .= '<a href="index.php?action=view&sort=' . $sort . '&page=' . $i . '" ' . $active . '>' . $i . '</a> ';
        }
        $html .= '</div>';
    }
    return $html;
}
?>