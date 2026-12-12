<?php

declare(strict_types=1);

namespace LapostaApi\Query;

use InvalidArgumentException;
use LapostaApi\Type\MemberState;
use LapostaApi\Type\SortOrder;

/**
 * Query parameters for `MemberApi::all()` and `MemberApi::page()`.
 *
 * Filters the members of a list by state, label or search terms, sets their order, and
 * pages through them. Without a limit or a cursor, `MemberApi::all()` returns the complete
 * list in one response, as it always did.
 */
class MemberListQuery implements CursorQueryParametersInterface
{
    use CursorPaginationTrait;

    private ?MemberState $state = null;
    private ?string $label = null;
    private ?string $search = null;
    private ?string $orderBy = null;
    private ?SortOrder $order = null;

    /**
     * Start a new immutable member listing query.
     */
    public static function create(): static
    {
        return new static();
    }

    /**
     * Only members with this state.
     *
     * Accepts a `MemberState` or one of "active", "unsubscribed" and "cleaned".
     * Pass null to clear the filter.
     */
    public function withState(MemberState|string|null $state): static
    {
        $query = clone $this;
        $query->state = $state === null ? null : QueryParameterHelper::enumValue($state, MemberState::class, 'state');

        return $query;
    }

    /**
     * Only members with this label, by its name (upper and lower case count as the same).
     *
     * One label per request; the API rejects a name the list has no label for.
     * Pass null to clear the filter.
     */
    public function withLabel(?string $label): static
    {
        $query = clone $this;
        $query->label = $label === null ? null : QueryParameterHelper::nonEmptyString($label, 'label');

        return $query;
    }

    /**
     * Only members matching these search terms, as the member search in the application finds them:
     * in the email address and in every text, numeric and select field, case-insensitive.
     *
     * Pass null to clear the search.
     */
    public function withSearch(?string $search): static
    {
        $query = clone $this;
        $query->search = $search === null ? null : QueryParameterHelper::nonEmptyString($search, 'search');

        return $query;
    }

    /**
     * Order the members by one or more keys: "email", "signup_date", or the tag of a text field
     * of the list without braces, for example "lastname".
     *
     * Several keys may be passed as an array or as one comma-separated string.
     * Pass null for the default order, the order in which the members were added.
     *
     * @param string|string[]|null $orderBy
     */
    public function withOrderBy(string|array|null $orderBy): static
    {
        $query = clone $this;
        $query->orderBy = $orderBy === null ? null : self::orderByValue($orderBy);

        return $query;
    }

    /**
     * Set the sort direction for `withOrderBy()`.
     *
     * Accepts `SortOrder::ASC`, `SortOrder::DESC`, "asc", or "desc".
     * Pass null to use the API default, ascending.
     */
    public function withOrder(SortOrder|string|null $order): static
    {
        $query = clone $this;
        $query->order = $order === null ? null : QueryParameterHelper::sortOrder($order, 'order');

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
                'state' => $this->state?->value,
                'label' => $this->label,
                'search' => $this->search,
                'order_by' => $this->orderBy,
                'order' => $this->order?->value,
            ]),
        );
    }

    /**
     * @param string|string[] $orderBy
     */
    private static function orderByValue(string|array $orderBy): string
    {
        $keys = is_array($orderBy) ? $orderBy : explode(',', $orderBy);
        $keys = array_map(
            static function ($key): string {
                if (!is_string($key)) {
                    throw new InvalidArgumentException('order_by keys must be strings.');
                }

                return QueryParameterHelper::nonEmptyString($key, 'order_by');
            },
            $keys,
        );

        if ($keys === []) {
            throw new InvalidArgumentException('order_by cannot be empty.');
        }

        return implode(',', $keys);
    }
}
