<?php

declare(strict_types=1);

namespace LapostaApi\Type;

/**
 * Campaign statuses accepted by the `status` filter of the campaign listing.
 */
enum CampaignStatus: string
{
    /**
     * Campaigns that have not been sent yet, scheduled campaigns included.
     */
    case DRAFT = 'draft';

    /**
     * Campaigns that are being sent or have been sent.
     */
    case SENT = 'sent';
}
