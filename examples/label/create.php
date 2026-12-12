<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$listId = getenv('LP_EX_LIST_ID');

// Validate required variables
if (!$listId) {
    echo "Error: LP_EX_LIST_ID environment variable is not set. This is required to identify the list.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Create label
// When the list already has a label with this name, the existing label is returned unchanged.
$labelApi = $laposta->labelApi();
$labelData = [
    'name' => 'Customer',
    'color' => 'green', // Optional: red, orange, yellow, green, teal, blue, violet, purple, pink or brown
];
try {
    $result = $labelApi->create($listId, $labelData);
    echo "Label created successfully in list '$listId':\n";
    print_r($result);
} catch (ApiException $e) {
    echo "ApiException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (ClientException $e) {
    echo "ClientException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
