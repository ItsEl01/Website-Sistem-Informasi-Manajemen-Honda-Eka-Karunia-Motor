<?php

namespace App\Libraries;

use DateTimeImmutable;
use Throwable;

class OrderPeriodBuckets
{
    public const PERIOD_WEEK = 'week';
    public const PERIOD_MONTH = 'month';
    public const PERIOD_OLDER = 'older';

    /**
     * @param list<array<string, mixed>> $orders
     *
     * @return array<string, array{label: string, hint: string, count: int, days: array<string, list<array<string, mixed>>>}>
     */
    public static function group(array $orders, ?DateTimeImmutable $today = null): array
    {
        $today = $today ?? new DateTimeImmutable(date('Y-m-d'));
        $weekStart = $today->modify('-6 days');
        $monthStart = $today->modify('-29 days');

        $groups = [
            self::PERIOD_WEEK => [
                'label' => '7 Hari Terakhir',
                'hint'  => 'Pesanan dari ' . $weekStart->format('d-m-Y') . ' sampai hari ini',
                'count' => 0,
                'days'  => [],
            ],
            self::PERIOD_MONTH => [
                'label' => '8-30 Hari Terakhir',
                'hint'  => 'Pesanan dari ' . $monthStart->format('d-m-Y') . ' sampai sebelum 7 hari terakhir',
                'count' => 0,
                'days'  => [],
            ],
            self::PERIOD_OLDER => [
                'label' => 'Lebih Lama',
                'hint'  => 'Pesanan sebelum ' . $monthStart->format('d-m-Y'),
                'count' => 0,
                'days'  => [],
            ],
        ];

        foreach ($orders as $order) {
            $orderDate = self::parseOrderDate($order['tanggal_pesan'] ?? null);
            $bucket = self::PERIOD_OLDER;

            if ($orderDate >= $weekStart) {
                $bucket = self::PERIOD_WEEK;
            } elseif ($orderDate >= $monthStart) {
                $bucket = self::PERIOD_MONTH;
            }

            $dateKey = $orderDate->format('Y-m-d');
            $groups[$bucket]['days'][$dateKey][] = $order;
            $groups[$bucket]['count']++;
        }

        return $groups;
    }

    /**
     * @return array{operator: string, date: string}|null
     */
    public static function queryDateBound(string $period, ?DateTimeImmutable $today = null): ?array
    {
        $today = $today ?? new DateTimeImmutable(date('Y-m-d'));

        return match ($period) {
            self::PERIOD_WEEK => [
                'operator' => '>=',
                'date'     => $today->modify('-6 days')->format('Y-m-d'),
            ],
            self::PERIOD_MONTH => [
                'operator' => '>=',
                'date'     => $today->modify('-29 days')->format('Y-m-d'),
            ],
            self::PERIOD_OLDER => [
                'operator' => '<',
                'date'     => $today->modify('-29 days')->format('Y-m-d'),
            ],
            default => null,
        };
    }

    private static function parseOrderDate(mixed $date): DateTimeImmutable
    {
        try {
            return new DateTimeImmutable((string) ($date ?: date('Y-m-d')));
        } catch (Throwable) {
            return new DateTimeImmutable(date('Y-m-d'));
        }
    }
}
