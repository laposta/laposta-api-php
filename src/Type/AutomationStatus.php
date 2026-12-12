<?php

declare(strict_types=1);

namespace LapostaApi\Type;

/**
 * Automation statuses accepted by the `status` filter of the automation listing.
 */
enum AutomationStatus: string
{
    /**
     * Automations that are running, including those with changes that have not been activated yet.
     */
    case ACTIVE = 'active';

    /**
     * Automations that are not running.
     */
    case INACTIVE = 'inactive';
}
