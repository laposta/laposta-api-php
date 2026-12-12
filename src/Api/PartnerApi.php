<?php

declare(strict_types=1);

namespace LapostaApi\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;

/**
 * Requests that belong to a partner API key rather than to one account.
 *
 * With a partner API key, set the account to work in with `Laposta::setAccountId()` (or the
 * `accountId` constructor argument); all other APIs then work in that account. The requests
 * of this class never send the account id.
 */
class PartnerApi extends BaseApi
{
    /**
     * Get all accounts of the partner environment.
     *
     * Each account holds the `account_id` to pass to `Laposta::setAccountId()`. Deleted accounts
     * are left out; blocked accounts are included, with `blocked` or `blocked_api` set to true.
     *
     * @return array All accounts data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function accounts(): array
    {
        return $this->sendRequest(
            'GET',
            ['accounts'],
        );
    }

    /**
     * The partner requests are made without an account, so the password stays empty.
     */
    protected function getBasicAuthPassword(): string
    {
        return '';
    }
}
