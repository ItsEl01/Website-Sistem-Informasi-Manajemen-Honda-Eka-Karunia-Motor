<?php

use App\Libraries\OrderPeriodBuckets;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class OrderPeriodBucketsTest extends CIUnitTestCase
{
    public function testGroupsOrdersIntoExpectedPeriods(): void
    {
        $today = new DateTimeImmutable('2026-07-10');
        $orders = [
            ['id' => 1, 'tanggal_pesan' => '2026-07-10'],
            ['id' => 2, 'tanggal_pesan' => '2026-07-04'],
            ['id' => 3, 'tanggal_pesan' => '2026-06-20'],
            ['id' => 4, 'tanggal_pesan' => '2026-05-30'],
        ];

        $groups = OrderPeriodBuckets::group($orders, $today);

        $this->assertSame(2, $groups[OrderPeriodBuckets::PERIOD_WEEK]['count']);
        $this->assertSame(1, $groups[OrderPeriodBuckets::PERIOD_MONTH]['count']);
        $this->assertSame(1, $groups[OrderPeriodBuckets::PERIOD_OLDER]['count']);
    }

    public function testReturnsQueryBoundsForPeriodFilter(): void
    {
        $today = new DateTimeImmutable('2026-07-10');

        $this->assertSame(
            ['operator' => '>=', 'date' => '2026-07-04'],
            OrderPeriodBuckets::queryDateBound(OrderPeriodBuckets::PERIOD_WEEK, $today),
        );
        $this->assertSame(
            ['operator' => '>=', 'date' => '2026-06-11'],
            OrderPeriodBuckets::queryDateBound(OrderPeriodBuckets::PERIOD_MONTH, $today),
        );
        $this->assertSame(
            ['operator' => '<', 'date' => '2026-06-11'],
            OrderPeriodBuckets::queryDateBound(OrderPeriodBuckets::PERIOD_OLDER, $today),
        );
    }
}
