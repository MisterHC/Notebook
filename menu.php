<?php
function generateMenu($active) {
    $items = ['Просмотр', 'Добавление записи', 'Редактирование записи', 'Удаление записи'];
    $actions = ['view', 'add', 'edit', 'delete'];
    $html = '<div class="submenu">';
    foreach ($items as $i => $item) {
        $action = $actions[$i];
        $activeClass = ($active === $action) ? 'select' : '';
        $html .= '<a href="index.php?action=' . $action . '" class="' . $activeClass . '">' . $item . '</a>';
    }
    $html .= '</div>';
    
    // Дополнительные пункты сортировки для "Просмотр"
    if ($active === 'view') {
        $sortOptions = [
            'id' => 'по порядку добавления',
            'surname' => 'по фамилии',
            'birthdate' => 'по дате рождения'
        ];
        $currentSort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $html .= '<div class="submenu submenu-secondary">';
        foreach ($sortOptions as $key => $label) {
            $activeClass = ($currentSort === $key) ? 'select' : '';
            $html .= '<a href="index.php?action=view&sort=' . $key . '&page=' . (isset($_GET['page']) ? $_GET['page'] : 1) . '" class="' . $activeClass . '">' . $label . '</a>';
        }
        $html .= '</div>';
    }
    return $html;
}
?>