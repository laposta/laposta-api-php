<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Unit\Api;

use GuzzleHttp\Psr7\Response;
use LapostaApi\Api\ReportApi;
use LapostaApi\Query\ReportListQuery;

class ReportApiTest extends BaseTestCase
{
    protected ReportApi $reportApi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportApi = new ReportApi($this->laposta);
    }

    public function testGetReport(): void
    {
        $campaignId = 'campaign123';
        $responseData = [
            'id' => $campaignId,
            'stats' => [
                'sent' => 1000,
                'delivered' => 980,
            ],
        ];

        $this->executeApiTest(
            fn() => $this->reportApi->get($campaignId),
            200,
            $responseData,
            'GET',
            "/report/$campaignId",
            null,
            $responseData,
        );
    }

    public function testGetAllReports(): void
    {
        $responseData = [
            'data' => [
                ['id' => 'campaign123'],
                ['id' => 'campaign456'],
            ],
        ];

        $result = $this->executeApiTest(
            fn() => $this->reportApi->all(),
            200,
            $responseData,
            'GET',
            '/report',
            null,
            $responseData,
        );

        // Verify there are reports in the response
        $this->assertCount(2, $result['data']);
    }

    public function testGetAllReportsWithLimit(): void
    {
        $responseData = [
            'pagination' => ['limit' => 10, 'has_more' => false, 'next_cursor' => null],
            'data' => [['report' => ['campaign_id' => 'campaign123']]],
        ];

        $this->executeApiTest(
            fn() => $this->reportApi->all(ReportListQuery::create()->withLimit(10)),
            200,
            $responseData,
            'GET',
            '/report',
            null,
            $responseData,
            expectedQueryParams: ['limit' => '10'],
        );
    }

    public function testReportPageWithLimitKeepsLimitOnNextPage(): void
    {
        $this->mockHandler->append(
            new Response(200, [], json_encode([
                'pagination' => ['limit' => 1, 'has_more' => true, 'next_cursor' => 'opaque-cursor-1'],
                'data' => [['report' => ['campaign_id' => 'campaign123']]],
            ])),
            new Response(200, [], json_encode([
                'pagination' => ['limit' => 1, 'has_more' => false, 'next_cursor' => null],
                'data' => [['report' => ['campaign_id' => 'campaign456']]],
            ])),
        );

        $firstResult = $this->reportApi->page(ReportListQuery::create()->withLimit(1));
        $secondResult = $firstResult->next();

        $this->assertSame([['report' => ['campaign_id' => 'campaign456']]], $secondResult->items());

        parse_str($this->history[0]['request']->getUri()->getQuery(), $firstParams);
        parse_str($this->history[1]['request']->getUri()->getQuery(), $secondParams);
        $this->assertSame(['limit' => '1'], $firstParams);
        $this->assertSame(['limit' => '1', 'cursor' => 'opaque-cursor-1'], $secondParams);
    }

    public function testReportPageWithoutQuerySendsDefaultLimit(): void
    {
        $this->mockHandler->append(new Response(200, [], json_encode(['data' => []])));

        $result = $this->reportApi->page();

        $this->assertSame([], $result->items());
        $this->assertSame([], $result->pagination());
        $this->assertSame('limit=100', $this->history[0]['request']->getUri()->getQuery());
    }
}
