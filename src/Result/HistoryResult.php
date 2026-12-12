<?php

declare(strict_types=1);

namespace LapostaApi\Result;

/**
 * Represents one cursor-paginated history response page.
 *
 * Instances are returned by `MemberApi::history()` and `CampaignApi::history()`.
 * Use `events()` for the current page and `next()` to fetch the following page
 * with the same filters, ordering, and limit.
 */
class HistoryResult extends PageResult
{
    /**
     * Return the events in the current response page.
     *
     * @return array<int, array<string, mixed>>
     */
    public function events(): array
    {
        return $this->items();
    }

    /**
     * Return the ordering metadata reported by the API for this history page.
     *
     * @return array<string, mixed>
     */
    public function order(): array
    {
        $order = $this->responseData['order'] ?? [];

        return is_array($order) ? $order : [];
    }

    /**
     * Return the filters reported by the API for this history page.
     *
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $filters = $this->responseData['filters'] ?? [];

        return is_array($filters) ? $filters : [];
    }

    /**
     * {@inheritDoc}
     */
    protected function continuationErrorMessage(): string
    {
        return 'History continuation did not return a history result.';
    }
}
