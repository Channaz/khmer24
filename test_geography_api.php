<?php

// Simple test script to verify geography API endpoints
// Run this with: php test_geography_api.php

$baseUrl = 'http://localhost:8000/api/public/geo';

echo "Testing Geography API Endpoints\n";
echo "==============================\n\n";

// Test 1: Get provinces
echo "1. Testing GET /provinces\n";
$response = file_get_contents($baseUrl . '/provinces');
$data = json_decode($response, true);
if ($data && isset($data['success']) && $data['success']) {
    echo "✓ Provinces loaded successfully. Count: " . $data['count'] . "\n";
    if (!empty($data['data'])) {
        echo "  Sample province: " . $data['data'][0]['name_en'] . "\n";
    }
} else {
    echo "✗ Failed to load provinces\n";
    echo "Response: " . $response . "\n";
}

echo "\n";

// Test 2: Get districts (if we have provinces)
if (isset($data['data']) && !empty($data['data'])) {
    $provinceId = $data['data'][0]['id_geography'];
    echo "2. Testing GET /districts/{$provinceId}\n";
    $response = file_get_contents($baseUrl . '/districts/' . $provinceId);
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "✓ Districts loaded successfully. Count: " . $data['count'] . "\n";
        if (!empty($data['data'])) {
            echo "  Sample district: " . $data['data'][0]['name_en'] . "\n";
        }
    } else {
        echo "✗ Failed to load districts\n";
        echo "Response: " . $response . "\n";
    }
}

echo "\n";
echo "Test completed.\n";