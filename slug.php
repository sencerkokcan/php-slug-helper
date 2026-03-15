<?php
/**
 * PHP Slug Helper
 * Converts strings into URL-friendly slugs
 */

function create_slug($string) {
    // Küçük harfe çevir
    $slug = strtolower($string);
    
    // Türkçe karakterleri düzelt
    $turkish = ['ç','ş','ğ','ü','ö','ı','Ç','Ş','Ğ','Ü','Ö','İ'];
    $replace = ['c','s','g','u','o','i','C','S','G','U','O','I'];
    $slug = str_replace($turkish, $replace, $slug);
    
    // Özel karakterleri kaldır
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    
    // Boşlukları tireye çevir
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    
    // Baş ve sondaki tireleri temizle
    $slug = trim($slug, '-');
    
    return $slug;
}

// Örnek kullanım
// echo create_slug("Merhaba Dünya!"); // merhaba-dunya
