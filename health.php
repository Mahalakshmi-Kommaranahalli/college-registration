<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
echo json_encode([
    'status' => 'ok',
    'service' => 'Jain Institute of Technology, Davanagere — Online Registration Portal',
    'college_code' => '4JD',
    'php' => PHP_VERSION,
    'timestamp' => date('c'),
]);
