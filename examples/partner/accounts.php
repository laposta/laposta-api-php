<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;

// Set variables from environment
// A partner API key works in every account of the partner environment.
// Create one in the partner environment under Settings > API keys.
$partnerApiKey = getenv('LP_EX_PARTNER_API_KEY');

// Validate required variables
if (!$partnerApiKey) {
    echo "Error: LP_EX_PARTNER_API_KEY environment variable is not set. This is required for the partner requests.\n";
    exit(1);
}

// Initialize Laposta with the partner key
$laposta = new Laposta($partnerApiKey);

try {
    // List the accounts of the partner environment
    $accounts = $laposta->partnerApi()->accounts();
    echo "Accounts retrieved successfully:\n";
    print_r($accounts);

    // Work in the first account that is not blocked: its account_id is sent with every
    // following request
    foreach ($accounts['data'] as $entry) {
        $account = $entry['account'];
        if ($account['blocked'] || $account['blocked_api']) {
            continue;
        }

        $laposta->setAccountId($account['account_id']);
        $lists = $laposta->listApi()->all();
        echo "\nLists of account '{$account['name']}' ({$account['account_id']}):\n";
        print_r($lists);
        break;
    }
} catch (ApiException $e) {
    echo "ApiException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (ClientException $e) {
    echo "ClientException: " . $e->getMessage() . "\n";
    echo "Response body: " . $e->getResponseBody() . "\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
