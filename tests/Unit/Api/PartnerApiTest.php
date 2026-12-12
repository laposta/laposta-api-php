<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Unit\Api;

use GuzzleHttp\Psr7\Response;
use LapostaApi\Api\PartnerApi;

class PartnerApiTest extends BaseTestCase
{
    protected PartnerApi $partnerApi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->partnerApi = new PartnerApi($this->laposta);
    }

    public function testGetAccounts(): void
    {
        $responseData = [
            'data' => [
                [
                    'account' => [
                        'account_id' => 'wkq4mzhd2x',
                        'name' => 'Bakery The Mill',
                        'created' => '2026-03-12 09:41:07',
                        'created_iso' => '2026-03-12T09:41:07+01:00',
                        'blocked' => false,
                        'blocked_api' => false,
                    ],
                ],
            ],
        ];

        $result = $this->executeApiTest(
            fn() => $this->partnerApi->accounts(),
            200,
            $responseData,
            'GET',
            '/partner/accounts',
            null,
            $responseData,
        );

        $this->assertCount(1, $result['data']);
    }

    public function testAccountsNeverSendsTheAccountId(): void
    {
        $this->laposta->setAccountId('wkq4mzhd2x');
        $this->mockHandler->append(new Response(200, [], json_encode(['data' => []])));

        $this->partnerApi->accounts();

        $this->assertSame(
            'Basic ' . base64_encode('test-api-key:'),
            $this->history[0]['request']->getHeaderLine('Authorization'),
        );
    }

    public function testOtherApisSendTheAccountIdAsPassword(): void
    {
        $this->laposta->setAccountId('wkq4mzhd2x');
        $this->mockHandler->append(
            new Response(200, [], json_encode(['data' => []])),
            new Response(200, [], json_encode(['data' => []])),
        );

        $this->laposta->listApi()->all();
        $this->laposta->setAccountId(null);
        $this->laposta->listApi()->all();

        $this->assertSame(
            'Basic ' . base64_encode('test-api-key:wkq4mzhd2x'),
            $this->history[0]['request']->getHeaderLine('Authorization'),
        );
        $this->assertSame(
            'Basic ' . base64_encode('test-api-key:'),
            $this->history[1]['request']->getHeaderLine('Authorization'),
        );
    }
}
