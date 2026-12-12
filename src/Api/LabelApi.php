<?php

declare(strict_types=1);

namespace LapostaApi\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;

/**
 * The labels of a list.
 *
 * A label ID is a number; it is the same ID as in `options_full` of the labels field and in
 * segment definitions, and it stays the same when the label is renamed. To give a member a
 * label or take one away, pass `add_labels` or `remove_labels` to `MemberApi::create()` or
 * `MemberApi::update()`.
 */
class LabelApi extends BaseApi
{
    /**
     * Get a single label by ID.
     *
     * @param string $listId The ID of the list the label belongs to.
     * @param int|string $labelId The ID of the label to retrieve.
     *
     * @return array The label data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function get(string $listId, int|string $labelId): array
    {
        return $this->sendRequest(
            'GET',
            [$labelId],
            ['list_id' => $listId],
        );
    }

    /**
     * Create a new label.
     *
     * When the list already has a label with this name (upper and lower case count as the same),
     * the API returns that label unchanged. When the name belongs to a deleted label, that label
     * comes back with its members and the response contains `"restored": true`.
     *
     * @param string $listId The ID of the list to create the label in.
     * @param array $data The data for the new label: `name` (required, at most 40 characters) and
     *                    optionally `color` (red, orange, yellow, green, teal, blue, violet, purple,
     *                    pink or brown).
     *
     * @return array The created (or existing) label data.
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
     * Rename or recolor a label.
     *
     * The label keeps its ID and its members, and stays in the segments, campaigns and automations
     * that use it.
     *
     * @param string $listId The ID of the list the label belongs to.
     * @param int|string $labelId The ID of the label to update.
     * @param array $data The data to update: `name`, `color` or both. An empty `color` removes the color.
     *
     * @return array The updated label data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function update(string $listId, int|string $labelId, array $data): array
    {
        $data['list_id'] = $listId;

        return $this->sendRequest(
            'POST',
            [$labelId],
            body: $data,
        );
    }

    /**
     * Delete a label. The members stay; they no longer have the label afterwards.
     *
     * A label that is used in a segment, in the selection of a campaign or in an automation is
     * not deleted: the API returns error code 999 and `ApiException::getErrorDetails()` lists
     * where the label is used. Pass `$force = true` to delete it anyway.
     *
     * @param string $listId The ID of the list the label belongs to.
     * @param int|string $labelId The ID of the label to delete.
     * @param bool $force Whether to delete a label that is still in use.
     *
     * @return array The deleted label data, with state `deleted`.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function delete(string $listId, int|string $labelId, bool $force = false): array
    {
        $queryParams = ['list_id' => $listId];
        if ($force) {
            $queryParams['force'] = 'true';
        }

        return $this->sendRequest(
            'DELETE',
            [$labelId],
            $queryParams,
        );
    }

    /**
     * Get all labels of the given list.
     *
     * The response is not divided into pages: a list has at most 1,000 labels.
     *
     * @param string $listId The ID of the list.
     *
     * @return array All labels data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function all(string $listId): array
    {
        return $this->sendRequest(
            'GET',
            queryParams: ['list_id' => $listId],
        );
    }
}
