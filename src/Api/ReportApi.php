<?php

declare(strict_types=1);

namespace LapostaApi\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Query\CursorQueryParametersInterface;
use LapostaApi\Query\ReportListQuery;
use LapostaApi\Result\PageResult;

class ReportApi extends BaseApi
{
    /**
     * Get a report by campaign ID.
     *
     * @param string $campaignId The ID of the campaign to retrieve the report for.
     *
     * @return array The report data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function get(string $campaignId): array
    {
        return $this->sendRequest(
            'GET',
            [$campaignId],
        );
    }

    /**
     * Get all reports.
     *
     * Without a query, or with a query that sets neither a limit nor a cursor, all reports are
     * returned in one response. With a limit or a cursor the API returns one page, and the
     * response also holds a `pagination` block; `page()` handles the continuation for you.
     *
     * @param ReportListQuery|null $query Optional pagination.
     *
     * @return array All report data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function all(?ReportListQuery $query = null): array
    {
        return $this->sendRequest(
            'GET',
            queryParams: $query?->toQueryParams() ?? [],
        );
    }

    /**
     * Get one page of the reports of the account.
     *
     * The returned `PageResult` holds the reports of this page in `items()` and fetches the next
     * page with `PageResult::next()`. Without a limit in the query a page holds 100 reports;
     * the maximum is 1000.
     *
     * @param ReportListQuery|null $query Optional pagination.
     *
     * @return PageResult The page of reports.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function page(?ReportListQuery $query = null): PageResult
    {
        return $this->requestPage(
            $query ?? ReportListQuery::create(),
            [],
            function (CursorQueryParametersInterface $nextQuery): PageResult {
                if (!$nextQuery instanceof ReportListQuery) {
                    throw new \RuntimeException('Expected a report listing query.');
                }

                return $this->page($nextQuery);
            },
        );
    }
}
