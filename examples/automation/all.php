<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$status = getenv('LP_EX_AUTOMATION_STATUS') ?: null; // active or inactive; empty for all

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Get all automations, optionally only the active or the inactive ones
$automationApi = $laposta->automationApi();
try {
    $result = $automationApi->all($status);
    echo "Automations retrieved successfully:\n";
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
