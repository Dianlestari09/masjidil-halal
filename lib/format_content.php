<?php
/**
 * Helper function untuk memformat konten artikel
 * Menghilangkan escape sequences (\n, \r) dan menggantinya dengan <br>
 */

function format_content($content) {
    // Konversi escape sequences menjadi line breaks HTML
    $content = str_replace(['\\r\\n', '\\n', '\\r'], '<br>', $content);
    return $content;
}

function get_excerpt($content, $length = 200) {
    // Hapus tag HTML terlebih dahulu
    $text = strip_tags($content);
    // Konversi escape sequences
    $text = str_replace(['\\r\\n', '\\n', '\\r', '<br>'], ' ', $text);
    // Batasi panjang
    return htmlspecialchars(substr($text, 0, $length));
}
?>
