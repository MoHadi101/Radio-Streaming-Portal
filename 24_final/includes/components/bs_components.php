<?php

function accordion(array $data): string
{
    if (empty($data)) {
        return '';
    }

    $accordion_id = uniqid();
    $html = '<div class="accordion" id="accordion' . $accordion_id . '">';
    
    foreach ($data as $index => $item) {
        $collapseId = 'collapse' . $accordion_id . $index;
        $headingId = 'heading' . $accordion_id . $index;
        $isShow = !empty($item['show']) ? 'show' : '';
        $isCollapsed = !empty($item['show']) ? '' : 'collapsed';
        $ariaExpanded = !empty($item['show']) ? 'true' : 'false';
        
        $html .= '<div class="accordion-item">';
        $html .= '<h2 class="accordion-header" id="' . $headingId . '">';
        $html .= '<button class="accordion-button ' . $isCollapsed . '" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapseId . '" aria-expanded="' . $ariaExpanded . '" aria-controls="' . $collapseId . '">';
        $html .= htmlspecialchars($item['title']);
        $html .= '</button>';
        $html .= '</h2>';
        $html .= '<div id="' . $collapseId . '" class="accordion-collapse collapse ' . $isShow . '" aria-labelledby="' . $headingId . '" data-bs-parent="#accordion' . $accordion_id . '">';
        $html .= '<div class="accordion-body">';
        // WICHTIG: Body wird nicht escaped, damit HTML (Player, Bilder) funktioniert
        $html .= $item['body'];
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }
    
    $html .= '</div>';
    return $html;
}