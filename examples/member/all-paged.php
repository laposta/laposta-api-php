<?php

require_once __DIR__ . '/../bootstrap.php';

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Laposta;
use LapostaApi\Query\MemberListQuery;
use LapostaApi\Type\SortOrder;

// Set variables from environment
$apiKey = getenv('LP_EX_API_KEY');
$listId = getenv('LP_EX_LIST_ID');
$state = getenv('LP_EX_MEMBER_STATE') ?: null; // active, unsubscribed or cleaned
$label = getenv('LP_EX_MEMBER_LABEL') ?: null; // name of a label of the list
$search = getenv('LP_EX_MEMBER_SEARCH') ?: null;
$limit = (int)(getenv('LP_EX_MEMBER_PAGE_LIMIT') ?: 100);
$maxPages = max(1, (int)(getenv('LP_EX_MEMBER_MAX_PAGES') ?: 3));

// Validate required variables
if (!$listId) {
    echo "Error: LP_EX_LIST_ID environment variable is not set. This is required to identify the list.\n";
    exit(1);
}

// Initialize Laposta
$laposta = new Laposta($apiKey);

$query = MemberListQuery::create()
    ->withState($state)
    ->withLabel($label)
    ->withSearch($search)
    ->withOrderBy('email')
    ->withOrder(SortOrder::ASC)
    ->withLimit($limit);

// Get the members page by page
$memberApi = $laposta->memberApi();
try {
    $pageResult = $memberApi->page($listId, $query);
    $page = 1;
    while ($pageResult !== null) {
        echo "\nPage $page: " . count($pageResult->items()) . " members\n";
        foreach ($pageResult->items() as $entry) {
            echo '- ' . $entry['member']['email'] . "\n";
        }

        if (!$pageResult->hasMore()) {
            break;
        }

        if ($page >= $maxPages) {
            echo "\nMore members are available. Increase LP_EX_MEMBER_MAX_PAGES to fetch additional pages.\n";
            break;
        }

        $pageResult = $pageResult->next();
        $page++;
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
