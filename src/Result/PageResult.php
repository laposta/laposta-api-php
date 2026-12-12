<?php

declare(strict_types=1);

namespace LapostaApi\Result;

use Closure;
use LapostaApi\Query\CursorQueryParametersInterface;
use RuntimeException;

/**
 * Represents one page of a cursor-paginated API response.
 *
 * Instances are returned by the `page()` methods of the member, campaign and report APIs.
 * Use `items()` for the objects on the current page and `next()` to fetch the following page
 * with the same filters, ordering, and limit.
 */
class PageResult
{
    /**
     * Create a result page.
     *
     * Applications normally receive this from an API method rather than constructing it directly.
     *
     * @param array<string, mixed> $responseData
     * @param Closure(CursorQueryParametersInterface): static $fetchNext
     */
    public function __construct(
        protected array $responseData,
        protected CursorQueryParametersInterface $query,
        protected Closure $fetchNext,
    ) {
    }

    /**
     * Return the decoded API response data.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->responseData;
    }

    /**
     * Return the items in the current response page: the entries of the `data` array.
     *
     * @return array<int, array<string, mixed>>
     */
    public function items(): array
    {
        $items = $this->responseData['data'] ?? [];

        return is_array($items) ? $items : [];
    }

    /**
     * Return the pagination metadata for the current page.
     *
     * This is the decoded `pagination` response block. Use
     * `hasMore()`, `nextCursor()`, and `next()` for the common continuation
     * workflow.
     *
     * @return array<string, mixed>
     */
    public function pagination(): array
    {
        $pagination = $this->responseData['pagination'] ?? [];

        return is_array($pagination) ? $pagination : [];
    }

    /**
     * Whether another page is available.
     */
    public function hasMore(): bool
    {
        return ($this->pagination()['has_more'] ?? false) === true;
    }

    /**
     * Return the opaque cursor for the next page, if the API returned one.
     */
    public function nextCursor(): ?string
    {
        $cursor = $this->pagination()['next_cursor'] ?? null;

        return is_string($cursor) && $cursor !== '' ? $cursor : null;
    }

    /**
     * Fetch the next page using the original query with the next cursor.
     *
     * Returns null when the current page has no continuation.
     */
    public function next(): ?static
    {
        $cursor = $this->nextCursor();
        if (!$this->hasMore() || $cursor === null) {
            return null;
        }

        $fetchNext = $this->fetchNext;
        $result = $fetchNext($this->query->withCursor($cursor));
        if (!$result instanceof static) {
            throw new RuntimeException($this->continuationErrorMessage());
        }

        return $result;
    }

    /**
     * The message of the exception `next()` throws when the continuation returns another type.
     */
    protected function continuationErrorMessage(): string
    {
        return 'Page continuation did not return a page result.';
    }
}
