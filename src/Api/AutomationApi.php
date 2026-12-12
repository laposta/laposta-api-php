<?php

declare(strict_types=1);

namespace LapostaApi\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Exception\ClientException;
use LapostaApi\Query\QueryParameterHelper;
use LapostaApi\Type\AutomationStatus;

/**
 * Automations: read them, start, stop, and activate their changes.
 *
 * When a check fails on `start()` or `refresh()`, the API returns error code 999 and
 * `ApiException::getErrorDetails()` lists each problem with the texts of the automation editor.
 */
class AutomationApi extends BaseApi
{
    /**
     * Get a single automation by ID.
     *
     * @param string $automationId The ID of the automation to retrieve.
     *
     * @return array The automation data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function get(string $automationId): array
    {
        return $this->sendRequest(
            'GET',
            [$automationId],
        );
    }

    /**
     * Get all automations of the account. Deleted automations are left out.
     *
     * @param AutomationStatus|string|null $status Optional: only automations with this status,
     *                                             "active" or "inactive". Null for all automations.
     *
     * @return array All automations data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function all(AutomationStatus|string|null $status = null): array
    {
        $queryParams = [];
        if ($status !== null) {
            $queryParams['status'] = QueryParameterHelper::enumValue($status, AutomationStatus::class, 'status')->value;
        }

        return $this->sendRequest(
            'GET',
            queryParams: $queryParams,
        );
    }

    /**
     * Start an inactive automation, as the Activate button in the application does.
     *
     * The automation is checked first; when something is wrong, it stays inactive.
     *
     * @param string $automationId The ID of the automation.
     *
     * @return array The automation data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function start(string $automationId): array
    {
        return $this->sendRequest(
            'POST',
            [$automationId, 'action', 'start'],
        );
    }

    /**
     * Pause an active automation, as the Pause button in the application does.
     *
     * Members already in the automation stay where they are and continue when it is started again.
     *
     * @param string $automationId The ID of the automation.
     *
     * @return array The automation data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function stop(string $automationId): array
    {
        return $this->sendRequest(
            'POST',
            [$automationId, 'action', 'stop'],
        );
    }

    /**
     * Activate the changes of an active automation, as the Activate changes button in the
     * application does.
     *
     * The changes are checked first; when something is wrong, the automation keeps running its
     * previous version.
     *
     * @param string $automationId The ID of the automation.
     *
     * @return array The automation data.
     * @throws ApiException
     * @throws ClientException
     * @throws \JsonException
     */
    public function refresh(string $automationId): array
    {
        return $this->sendRequest(
            'POST',
            [$automationId, 'action', 'refresh'],
        );
    }
}
