<?php
// build variant 1

require __DIR__ . '/../src/WeatherRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Weather</h1>";
echo "<p>You searched for: " . $q . "</p>";
