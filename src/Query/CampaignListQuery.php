<?php

declare(strict_types=1);

namespace LapostaApi\Query;

use LapostaApi\Type\CampaignStatus;

/**
 * Query parameters for `CampaignApi::all()` and `CampaignApi::page()`.
 *
 * Filters the campaigns of the account by status and pages through them. Without a limit
 * or a cursor, `CampaignApi::all()` returns all campaigns in one response, as it always did.
 */
class CampaignListQuery implements CursorQueryParametersInterface
{
    use CursorPaginationTrait;

    private ?CampaignStatus $status = null;

    /**
     * Start a new immutable campaign listing query.
     */
    public static function create(): static
    {
        return new static();
    }

    /**
     * Only campaigns with this status.
     *
     * Accepts a `CampaignStatus`, "draft" (not sent yet, scheduled campaigns included)
     * or "sent" (being sent or sent). Pass null for all campaigns.
     */
    public function withStatus(CampaignStatus|string|null $status): static
    {
        $query = clone $this;
        $query->status = $status === null
            ? null
            : QueryParameterHelper::enumValue($status, CampaignStatus::class, 'status');

        return $query;
    }

    /**
     * Return query parameters for the HTTP request.
     *
     * @return array<string, int|string>
     */
    public function toQueryParams(): array
    {
        return array_merge(
            $this->paginationQueryParams(),
            QueryParameterHelper::withoutNullValues([
                'status' => $this->status?->value,
            ]),
        );
    }
}
