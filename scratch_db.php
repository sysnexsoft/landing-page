<?php
$file = 'public/uploads/6200c68a86e15_180x180.jpg';
if (file_exists($file)) {
    echo "Size: " . filesize($file) . " bytes\n";
} else {
    echo "File not found\n";
}
