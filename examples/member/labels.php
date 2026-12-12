<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$listId = getenv('LP_EX_LIST_ID');
$memberId = getenv('LP_EX_MEMBER_ID');
$labelToAdd = getenv('LP_EX_LABEL_NAME_TO_ADD');
$labelToRemove = getenv('LP_EX_LABEL_NAME_TO_REMOVE') ?: null;

// Validate required variables
if (!$listId) {
    echo "Error: LP_EX_LIST_ID environment variable is not set. This is required to identify the list.\n";
    exit(1);
}

if (!$memberId) {
    echo "Error: LP_EX_MEMBER_ID environment variable is not set. This is required to identify the member.\n";
    exit(1);
}

if (!$labelToAdd) {
    echo "Error: LP_EX_LABEL_NAME_TO_ADD environment variable is not set. Use the name of a label of the list.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

// Add and remove labels; the member keeps its other labels.
// Label names are matched without regard to upper and lower case. A name that is not a label
// of the list is refused (error code 203): create the label first with the Label API.
// To replace all labels at once, pass an array of names under the labels field in custom_fields
// instead, for example ['custom_fields' => ['labels' => ['Customer', 'Newsletter']]],
// or an empty string to remove all labels.
$memberApi = $laposta->memberApi();
$updateData = [
    'add_labels' => [$labelToAdd],
];
if ($labelToRemove !== null) {
    $updateData['remove_labels'] = [$labelToRemove];
}
try {
    $result = $memberApi->update($listId, $memberId, $updateData);
    echo "Labels of member '$memberId' updated successfully:\n";
    print_r($result['member']['custom_fields']);
} catch (ApiException $e) {
    echo "ApiException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (ClientException $e) {
    echo "ClientException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
