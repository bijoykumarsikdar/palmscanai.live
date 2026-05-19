<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

// Ensure uploads directory exists
$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle Base64 or File Upload
$imageData = null;
if (isset($_POST['image'])) {
    $imageData = $_POST['image'];
    $imageData = str_replace('data:image/png;base64,', '', $imageData);
    $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
    $imageData = str_replace(' ', '+', $imageData);
    $data = base64_decode($imageData);
    $fileName = uniqid() . '.jpg';
    $filePath = $uploadDir . $fileName;
    file_put_contents($filePath, $data);
} elseif (isset($_FILES['palm_image'])) {
    $file = $_FILES['palm_image'];
    $fileName = uniqid() . '_' . basename($file['name']);
    $filePath = $uploadDir . $fileName;
    
    // Simple validation
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['error' => 'Invalid file type']);
        exit;
    }
    
    if ($file['size'] > 5000000) { // 5MB limit
        echo json_encode(['error' => 'File too large']);
        exit;
    }

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        echo json_encode(['error' => 'Failed to save upload']);
        exit;
    }
} else {
    echo json_encode(['error' => 'No image provided']);
    exit;
}

// Simulated AI Palm Reading Engine
$predictions = [
    'life_line' => [
        'title' => 'Life Line',
        'content' => 'Your life line shows a deep, continuous curve, suggesting strong vitality and resilience. You have a natural ability to bounce back from challenges.',
        'score' => rand(75, 98)
    ],
    'heart_line' => [
        'title' => 'Heart Line',
        'content' => 'A clear heart line indicates an empathetic nature. You value deep connections and possess a sophisticated emotional intelligence.',
        'score' => rand(70, 95)
    ],
    'career' => [
        'title' => 'Career & Wealth',
        'content' => 'The intersection of your lines suggests a peak in professional success around age 32. Financial stability will come through creative ventures.',
        'score' => rand(80, 99)
    ],
    'personality' => [
        'title' => 'Personality Traits',
        'content' => 'The mount of Venus is prominent, indicating a passionate and artistic soul. You are driven by inspiration rather than routine.',
        'score' => rand(85, 96)
    ]
];

$results = [
    'success' => true,
    'image_url' => $filePath,
    'energy' => rand(70, 99),
    'wealth' => rand(60, 95),
    'love' => rand(75, 98),
    'predictions' => $predictions,
    'lucky_age' => rand(24, 38),
    'confidence' => 98.4
];

echo json_encode($results);
?>
