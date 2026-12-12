<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$listId = getenv('LP_EX_LIST_ID');
$labelId = getenv('LP_EX_LABEL_ID_TO_DELETE');
// Delete the label even when a segment, campaign or automation still uses it
$force = filter_var(getenv('LP_EX_LABEL_DELETE_FORCE') ?: 'false', FILTER_VALIDATE_BOOLEAN);

// Validate required variables
if (!$listId) {
    echo "Error: LP_EX_LIST_ID environment variable is not set. This is required to identify the list.\n";
    exit(1);
}

if (!$labelId) {
    echo "Error: LP_EX_LABEL_ID_TO_DELETE environment variable is not set. This identifies the label to delete.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Delete label
$labelApi = $laposta->labelApi();
try {
    $result = $labelApi->delete($listId, $labelId, $force);
    echo "Label with ID '$labelId' deleted successfully:\n";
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
