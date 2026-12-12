<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Integration\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Tests\Integration\BaseIntegrationTestCase;
use LapostaApi\Type\AutomationStatus;

/**
 * Read-only checks: automations cannot be created through the API, so these tests never
 * start or stop an automation of the test account.
 */
class AutomationApiIntegrationTest extends BaseIntegrationTestCase
{
    public function testGetAllAutomations(): void
    {
        $response = $this->laposta->automationApi()->all();

        $this->assertArrayHasKey('data', $response);
        $this->assertIsArray($response['data']);
        foreach ($response['data'] as $entry) {
            $this->assertArrayHasKey('automation_id', $entry['automation']);
            $this->assertContains($entry['automation']['status'], ['active', 'inactive']);
        }
    }

    public function testGetAllAutomationsFiltersOnStatus(): void
    {
        foreach (AutomationStatus::cases() as $status) {
            $response = $this->laposta->automationApi()->all($status);
            $this->assertArrayHasKey('data', $response);
            $this->assertIsArray($response['data']);
            foreach ($response['data'] as $entry) {
                $this->assertSame($status->value, $entry['automation']['status']);
            }
        }
    }

    public function testGetAutomation(): void
    {
        $all = $this->laposta->automationApi()->all();
        if (empty($all['data'])) {
            $this->markTestSkipped('The test account has no automations.');
        }

        $automationId = $all['data'][0]['automation']['automation_id'];
        $response = $this->laposta->automationApi()->get($automationId);

        $this->assertSame($automationId, $response['automation']['automation_id']);
    }

    public function testStopUnknownAutomationFails(): void
    {
        $this->expectException(ApiException::class);

        $this->laposta->automationApi()->stop('unknown' . $this->generateRandomString(6));
    }
}
