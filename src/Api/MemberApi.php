<?php

declare(strict_types=1);

namespace LapostaApi\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Query\CursorQueryParametersInterface;
use LapostaApi\Query\MemberHistoryQuery;
use LapostaApi\Query\MemberListQuery;
use LapostaApi\Result\HistoryResult;
use LapostaApi\Result\PageResult;

class MemberApi extends BaseApi
{
    /**
     * Get a single member by ID.
     *
     * @param string $listId The ID of the list containing the member.
     * @param string $memberId The ID of the member to retrieve.
     *
     * @return array The member data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function get(string $listId, string $memberId): array
    {
        return $this->sendRequest(
            'GET',
            [$memberId],
            queryParams: ['list_id' => $listId],
        );
    }

    /**
     * Get event history for a single member.
     *
     * This performs one cursor-paginated API request. The returned
     * `HistoryResult` contains the current page and can fetch the next page
     * with `HistoryResult::next()`.
     *
     * Member history contains events for the member in the given list, such as
     * subscribed, modified, delivery, and engagement events. Use a
     * `MemberHistoryQuery` to filter by campaign or event date.
     * The API route is `/member/{member_id}/history` with `list_id` in the
     * query string.
     *
     * @param string $listId The ID of the list containing the member.
     * @param string $memberId The ID of the member to retrieve the history for.
     * @param MemberHistoryQuery|null $query Optional history filters, ordering, and pagination.
     *
     * @return HistoryResult The member history result.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function history(string $listId, string $memberId, ?MemberHistoryQuery $query = null): HistoryResult
    {
        $query ??= MemberHistoryQuery::create();
        $queryParams = array_merge(['list_id' => $listId], $query->toQueryParams());

        $response = $this->sendRequest(
            'GET',
            [$memberId, 'history'],
            queryParams: $queryParams,
        );

        return new HistoryResult(
            $response,
            $query,
            function (CursorQueryParametersInterface $nextQuery) use ($listId, $memberId): HistoryResult {
                if (!$nextQuery instanceof MemberHistoryQuery) {
                    throw new \RuntimeException('Expected a member history query.');
                }

                return $this->history($listId, $memberId, $nextQuery);
            },
        );
    }

    /**
     * Create a new member.
     *
     * @param string $listId The ID of the list to create the member in.
     * @param array $data The data for the new member. Labels can be given with `add_labels` (an array
     *                    of label names) or as an array of names under the labels field in `custom_fields`.
     *
     * @return array The created member data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function create(string $listId, array $data): array
    {
        $data['list_id'] = $listId;

        return $this->sendRequest(
            'POST',
            body: $data,
        );
    }

    /**
     * Update an existing member.
     *
     * @param string $listId The ID of the list containing the member.
     * @param string $memberId The ID of the member to update.
     * @param array $data The data to update the member with. `add_labels` and `remove_labels` (arrays of
     *                    label names) add and remove labels and keep the others; an array of names under the
     *                    labels field in `custom_fields` replaces all labels of the member.
     *
     * @return array The updated member data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function update(string $listId, string $memberId, array $data): array
    {
        $data['list_id'] = $listId;

        return $this->sendRequest(
            'POST',
            [$memberId],
            body: $data,
        );
    }

    /**
     * Delete a member.
     *
     * @param string $listId The ID of the list containing the member.
     * @param string $memberId The ID of the member to delete.
     *
     * @return array Response data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function delete(string $listId, string $memberId): array
    {
        return $this->sendRequest(
            'DELETE',
            [$memberId],
            queryParams: ['list_id' => $listId],
        );
    }

    /**
     * Get all members.
     *
     * Without a query, or with a query that sets neither a limit nor a cursor, the complete list
     * is returned in one response. With a limit or a cursor the API returns one page, and the
     * response also holds a `pagination` block; `page()` handles the continuation for you.
     *
     * @param string $listId The ID of the list to get members from.
     * @param MemberListQuery|null $query Optional filters (state, label, search), ordering and pagination.
     *
     * @return array All members data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function all(string $listId, ?MemberListQuery $query = null): array
    {
        return $this->sendRequest(
            'GET',
            queryParams: array_merge(['list_id' => $listId], $query?->toQueryParams() ?? []),
        );
    }

    /**
     * Get one page of the members of a list.
     *
     * The returned `PageResult` holds the members of this page in `items()` and fetches the
     * next page, with the same filters and order, with `PageResult::next()`. Without a limit
     * in the query a page holds 100 members; the maximum is 1000.
     *
     * @param string $listId The ID of the list to get members from.
     * @param MemberListQuery|null $query Optional filters (state, label, search), ordering and pagination.
     *
     * @return PageResult The page of members.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function page(string $listId, ?MemberListQuery $query = null): PageResult
    {
        return $this->requestPage(
            $query ?? MemberListQuery::create(),
            ['list_id' => $listId],
            function (CursorQueryParametersInterface $nextQuery) use ($listId): PageResult {
                if (!$nextQuery instanceof MemberListQuery) {
                    throw new \RuntimeException('Expected a member listing query.');
                }

                return $this->page($listId, $nextQuery);
            },
        );
    }
}
