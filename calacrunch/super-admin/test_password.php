<?php
$hashFromDb = '$2y$10$W7HRkPImoRf/8s7Cjz9CHehKZa3F5YyYosqnS/9Whs9Qjs3rA5IG2'; // copy the exact value from your DB
$plain = 'calacrunch123';

if (password_verify($plain, $hashFromDb)) {
    echo "✅ Password matches!";
} else {
    echo "❌ Password does not match!";
}
