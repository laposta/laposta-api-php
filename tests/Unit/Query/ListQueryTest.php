<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Unit\Query;

use InvalidArgumentException;
use LapostaApi\Query\CampaignListQuery;
use LapostaApi\Query\CursorQueryParametersInterface;
use LapostaApi\Query\MemberListQuery;
use LapostaApi\Query\ReportListQuery;
use LapostaApi\Type\CampaignStatus;
use LapostaApi\Type\MemberState;
use LapostaApi\Type\SortOrder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ListQueryTest extends TestCase
{
    public function testMemberListQueryBuildsKnownParameters(): void
    {
        $query = MemberListQuery::create()
            ->withState(MemberState::ACTIVE)
            ->withLabel(' Customer ')
            ->withSearch('example.net')
            ->withOrderBy(['lastname', 'firstname'])
            ->withOrder(SortOrder::DESC)
            ->withLimit(500)
            ->withCursor('opaque-cursor');

        $this->assertSame(
            [
                'limit' => 500,
                'cursor' => 'opaque-cursor',
                'state' => 'active',
                'label' => 'Customer',
                'search' => 'example.net',
                'order_by' => 'lastname,firstname',
                'order' => 'desc',
            ],
            $query->toQueryParams(),
        );
    }

    public function testMemberListQueryAcceptsStringsForEnums(): void
    {
        $query = MemberListQuery::create()
            ->withState('Unsubscribed')
            ->withOrderBy('email, signup_date')
            ->withOrder('ASC');

        $this->assertSame(
            ['state' => 'unsubscribed', 'order_by' => 'email,signup_date', 'order' => 'asc'],
            $query->toQueryParams(),
        );
    }

    public function testMemberListQueryCanClearValues(): void
    {
        $query = MemberListQuery::create()
            ->withState('cleaned')
            ->withLabel('VIP')
            ->withSearch('jan')
            ->withOrderBy('email')
            ->withOrder('desc')
            ->withLimit(10)
            ->withCursor('c');

        $cleared = $query
            ->withState(null)
            ->withLabel(null)
            ->withSearch(null)
            ->withOrderBy(null)
            ->withOrder(null)
            ->withLimit(null)
            ->withCursor(null);

        $this->assertSame([], $cleared->toQueryParams());
    }

    public function testListQueriesAreImmutable(): void
    {
        $query = MemberListQuery::create();
        $changed = $query->withState('active');

        $this->assertSame([], $query->toQueryParams());
        $this->assertSame(['state' => 'active'], $changed->toQueryParams());
    }

    public function testMemberListQueryRejectsUnknownState(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('state must be one of: active, unsubscribed, cleaned.');

        MemberListQuery::create()->withState('unconfirmed');
    }

    public static function invalidOrderByProvider(): array
    {
        return [
            'empty string' => [''],
            'empty key' => ['lastname,,firstname'],
            'empty array' => [[]],
            'non-string key' => [['lastname', 5]],
        ];
    }

    #[DataProvider('invalidOrderByProvider')]
    public function testMemberListQueryRejectsInvalidOrderBy(string|array $orderBy): void
    {
        $this->expectException(InvalidArgumentException::class);

        MemberListQuery::create()->withOrderBy($orderBy);
    }

    public function testMemberListQueryRejectsEmptyFilters(): void
    {
        foreach (['withLabel', 'withSearch'] as $method) {
            try {
                MemberListQuery::create()->$method('  ');
                $this->fail("Expected $method to reject an empty value");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('cannot be empty', $e->getMessage());
            }
        }
    }

    public function testCampaignListQueryBuildsKnownParameters(): void
    {
        $this->assertSame(
            ['limit' => 50, 'status' => 'draft'],
            CampaignListQuery::create()->withStatus(CampaignStatus::DRAFT)->withLimit(50)->toQueryParams(),
        );
        $this->assertSame(
            ['status' => 'sent'],
            CampaignListQuery::create()->withStatus('SENT')->toQueryParams(),
        );
        $this->assertSame([], CampaignListQuery::create()->withStatus('sent')->withStatus(null)->toQueryParams());
    }

    public function testCampaignListQueryRejectsUnknownStatus(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('status must be one of: draft, sent.');

        CampaignListQuery::create()->withStatus('scheduled');
    }

    public function testReportListQueryBuildsPaginationParameters(): void
    {
        $this->assertSame([], ReportListQuery::create()->toQueryParams());
        $this->assertSame(
            ['limit' => 25, 'cursor' => 'c'],
            ReportListQuery::create()->withLimit(25)->withCursor('c')->toQueryParams(),
        );
    }

    public function testListQueriesSupportCursorContinuation(): void
    {
        foreach ([MemberListQuery::create(), CampaignListQuery::create(), ReportListQuery::create()] as $query) {
            $this->assertInstanceOf(CursorQueryParametersInterface::class, $query);
        }
    }
}
