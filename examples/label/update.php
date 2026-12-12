<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$listId = getenv('LP_EX_LIST_ID');
$labelId = getenv('LP_EX_LABEL_ID');

// Validate required variables
if (!$listId) {
    echo "Error: LP_EX_LIST_ID environment variable is not set. This is required to identify the list.\n";
    exit(1);
}

if (!$labelId) {
    echo "Error: LP_EX_LABEL_ID environment variable is not set. This is required to identify the label to update.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Rename and recolor label
$labelApi = $laposta->labelApi();
$updateData = [
    'name' => 'Regular customer',
    'color' => 'blue', // An empty value removes the color
];
try {
    $result = $labelApi->update($listId, $labelId, $updateData);
    echo "Label with ID '$labelId' updated successfully:\n";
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
