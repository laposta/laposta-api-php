<?php

declare(strict_types=1);

namespace LapostaApi\Query;

/**
 * Query parameters for `ReportApi::all()` and `ReportApi::page()`.
 *
 * Pages through the reports of the account. Without a limit or a cursor,
 * `ReportApi::all()` returns all reports in one response, as it always did.
 */
class ReportListQuery implements CursorQueryParametersInterface
{
    use CursorPaginationTrait;

    /**
     * Start a new immutable report listing query.
     */
    public static function create(): static
    {
        return new static();
    }

    /**
     * Return query parameters for the HTTP request.
     *
     * @return array<string, int|string>
     */
    public function toQueryParams(): array
    {
        return $this->paginationQueryParams();
    }
}
