<?php
function getFileExtension($filePath) {
    if (!is_string($filePath) || empty($filePath)) {
        return '';
    }

    $path_parts = pathinfo($filePath);

    if (isset($path_parts['extension'])) {
        return strtolower($path_parts['extension']);
    }

    return '';
}


?>
