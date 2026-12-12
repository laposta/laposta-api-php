<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$automationId = getenv('LP_EX_AUTOMATION_ID');

// Validate required variables
if (!$automationId) {
    echo "Error: LP_EX_AUTOMATION_ID environment variable is not set. This is required to identify the automation.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Activate the changes of an active automation. When the check fails, the previous version keeps
// running and the error details list what is wrong.
$automationApi = $laposta->automationApi();
try {
    $result = $automationApi->refresh($automationId);
    echo "Automation with ID '$automationId' refreshed successfully:\n";
    print_r($result);
} catch (ApiException $e) {
    echo "ApiException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
    if ($e->getErrorDetails() !== null) {
        echo "Error details:\n";
        print_r($e->getErrorDetails());
    }
} catch (ClientException $e) {
    echo "ClientException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
