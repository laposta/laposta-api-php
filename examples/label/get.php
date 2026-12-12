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
    echo "Error: LP_EX_LABEL_ID environment variable is not set. This is required to identify the label.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Get label
$labelApi = $laposta->labelApi();
try {
    $result = $labelApi->get($listId, $labelId);
    echo "Label with ID '$labelId' retrieved successfully:\n";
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
