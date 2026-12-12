<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Unit\Api;

use LapostaApi\Api\LabelApi;

class LabelApiTest extends BaseTestCase
{
    protected LabelApi $labelApi;
    protected string $listId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->listId = 'list123';
        $this->labelApi = new LabelApi($this->laposta);
    }

    protected function labelObject(int $labelId, string $name, ?string $color, string $state = 'active'): array
    {
        return [
            'label' => [
                'label_id' => $labelId,
                'list_id' => $this->listId,
                'name' => $name,
                'color' => $color,
                'members' => ['active' => 3],
                'timezone' => 'Europe/Amsterdam',
                'created' => '2026-12-11 10:15:00',
                'created_iso' => '2026-12-11T10:15:00+01:00',
                'state' => $state,
            ],
        ];
    }

    public function testGetLabel(): void
    {
        $responseData = $this->labelObject(12, 'Customer', 'green');

        $this->executeApiTest(
            fn() => $this->labelApi->get($this->listId, 12),
            200,
            $responseData,
            'GET',
            '/label/12',
            null,
            $responseData,
            expectedQueryParams: ['list_id' => $this->listId],
        );
    }

    public function testCreateLabel(): void
    {
        $responseData = $this->labelObject(12, 'Customer', 'green');

        $this->executeApiTest(
            fn() => $this->labelApi->create($this->listId, ['name' => 'Customer', 'color' => 'green']),
            201,
            $responseData,
            'POST',
            '/label',
            ['list_id' => $this->listId, 'name' => 'Customer', 'color' => 'green'],
            $responseData,
        );
    }

    public function testUpdateLabel(): void
    {
        $responseData = $this->labelObject(12, 'Regular customer', 'blue');

        $this->executeApiTest(
            fn() => $this->labelApi->update($this->listId, '12', ['name' => 'Regular customer', 'color' => 'blue']),
            200,
            $responseData,
            'POST',
            '/label/12',
            ['list_id' => $this->listId, 'name' => 'Regular customer', 'color' => 'blue'],
            $responseData,
        );
    }

    public function testDeleteLabelWithoutForceSendsNoForceParameter(): void
    {
        $responseData = $this->labelObject(12, 'Customer', 'green', 'deleted');

        $this->executeApiTest(
            fn() => $this->labelApi->delete($this->listId, 12),
            200,
            $responseData,
            'DELETE',
            '/label/12',
            null,
            $responseData,
            expectedQueryParams: ['list_id' => $this->listId],
        );

        parse_str($this->history[0]['request']->getUri()->getQuery(), $queryParams);
        $this->assertArrayNotHasKey('force', $queryParams);
    }

    public function testDeleteLabelWithForce(): void
    {
        $responseData = $this->labelObject(12, 'Customer', 'green', 'deleted');

        $this->executeApiTest(
            fn() => $this->labelApi->delete($this->listId, 12, true),
            200,
            $responseData,
            'DELETE',
            '/label/12',
            null,
            $responseData,
            expectedQueryParams: ['list_id' => $this->listId, 'force' => 'true'],
        );
    }

    public function testGetAllLabels(): void
    {
        $responseData = [
            'data' => [
                $this->labelObject(12, 'Customer', 'green'),
                $this->labelObject(15, 'VIP', null),
            ],
        ];

        $result = $this->executeApiTest(
            fn() => $this->labelApi->all($this->listId),
            200,
            $responseData,
            'GET',
            '/label',
            null,
            $responseData,
            expectedQueryParams: ['list_id' => $this->listId],
        );

        $this->assertCount(2, $result['data']);
    }
}
