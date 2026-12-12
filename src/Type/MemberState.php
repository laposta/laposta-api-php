<?php

declare(strict_types=1);

namespace LapostaApi\Type;

/**
 * Member states accepted by the `state` filter of the member listing.
 */
enum MemberState: string
{
    /**
     * Members who are subscribed.
     */
    case ACTIVE = 'active';

    /**
     * Members who unsubscribed.
     */
    case UNSUBSCRIBED = 'unsubscribed';

    /**
     * Members who were removed, for example after a hard bounce.
     */
    case CLEANED = 'cleaned';
}
