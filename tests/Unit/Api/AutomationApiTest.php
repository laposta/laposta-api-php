<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Unit\Api;

use InvalidArgumentException;
use LapostaApi\Api\AutomationApi;
use LapostaApi\Type\AutomationStatus;
use PHPUnit\Framework\Attributes\DataProvider;

class AutomationApiTest extends BaseTestCase
{
    protected AutomationApi $automationApi;
    protected string $automationId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->automationId = 'pdq4k7wqcm';
        $this->automationApi = new AutomationApi($this->laposta);
    }

    protected function automationObject(string $status): array
    {
        return [
            'automation' => [
                'account_id' => 'wFiUS4HL4e',
                'automation_id' => $this->automationId,
                'name' => 'Welcome series',
                'status' => $status,
                'started' => 12,
                'timezone' => 'Europe/Amsterdam',
                'created' => '2026-03-02 10:14:51',
                'created_iso' => '2026-03-02T10:14:51+01:00',
                'modified' => '2026-11-13 11:20:44',
                'modified_iso' => '2026-11-13T11:20:44+01:00',
            ],
        ];
    }

    public function testGetAutomation(): void
    {
        $responseData = $this->automationObject('active');

        $this->executeApiTest(
            fn() => $this->automationApi->get($this->automationId),
            200,
            $responseData,
            'GET',
            "/automation/{$this->automationId}",
            null,
            $responseData,
        );
    }

    public function testGetAllAutomationsWithoutStatusSendsNoQuery(): void
    {
        $responseData = ['data' => [$this->automationObject('active'), $this->automationObject('inactive')]];

        $result = $this->executeApiTest(
            fn() => $this->automationApi->all(),
            200,
            $responseData,
            'GET',
            '/automation',
            null,
            $responseData,
        );

        $this->assertSame('', $this->history[0]['request']->getUri()->getQuery());
        $this->assertCount(2, $result['data']);
    }

    public function testGetAllAutomationsWithStatusEnum(): void
    {
        $responseData = ['data' => [$this->automationObject('active')]];

        $this->executeApiTest(
            fn() => $this->automationApi->all(AutomationStatus::ACTIVE),
            200,
            $responseData,
            'GET',
            '/automation',
            null,
            $responseData,
            expectedQueryParams: ['status' => 'active'],
        );
    }

    public function testGetAllAutomationsWithStatusString(): void
    {
        $responseData = ['data' => [$this->automationObject('inactive')]];

        $this->executeApiTest(
            fn() => $this->automationApi->all(' Inactive '),
            200,
            $responseData,
            'GET',
            '/automation',
            null,
            $responseData,
            expectedQueryParams: ['status' => 'inactive'],
        );
    }

    public function testGetAllAutomationsRejectsUnknownStatusBeforeRequest(): void
    {
        try {
            $this->automationApi->all('paused');
            $this->fail('Expected an InvalidArgumentException');
        } catch (InvalidArgumentException $e) {
            $this->assertSame('status must be one of: active, inactive.', $e->getMessage());
        }

        $this->assertCount(0, $this->history);
    }

    public static function actionProvider(): array
    {
        return [
            'start' => ['start', 'active'],
            'stop' => ['stop', 'inactive'],
            'refresh' => ['refresh', 'active'],
        ];
    }

    #[DataProvider('actionProvider')]
    public function testAutomationActions(string $action, string $status): void
    {
        $responseData = $this->automationObject($status);

        $this->executeApiTest(
            fn() => $this->automationApi->$action($this->automationId),
            200,
            $responseData,
            'POST',
            "/automation/{$this->automationId}/action/$action",
            null,
            $responseData,
        );

        $this->assertSame('', (string)$this->history[0]['request']->getBody());
    }
}
