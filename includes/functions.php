<?php
// File: /flexpoint/includes/functions.php

if (!function_exists('url')) {
    function url(string $path = ''): string {
        // ***** IMPORTANTE: Ajuste esta linha para o caminho da sua pasta de projeto *****
        // Se o seu site está em http://localhost/FLEXPOINT/FLEXPOINT/, use '/FLEXPOINT/FLEXPOINT/'
        // Se está em http://localhost/FLEXPOINT/, use '/FLEXPOINT/'
        $baseUrl = '/FLEXPOINT/FLEXPOINT/'; 
        return $baseUrl . ltrim($path, '/');
    }
}
?>