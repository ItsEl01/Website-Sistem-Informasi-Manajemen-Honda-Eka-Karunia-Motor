<?php

namespace App\Libraries;

use DateTimeImmutable;
use Throwable;

class BackupStatus
{
    private const MARKER_FILE = WRITEPATH . 'backups/last_excel_backup.json';

    public function mark(string $range, int $orderCount): void
    {
        $directory = dirname(self::MARKER_FILE);
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        file_put_contents(self::MARKER_FILE, json_encode([
            'range'       => $range,
            'order_count' => $orderCount,
            'created_at'  => date('Y-m-d H:i:s'),
        ], JSON_PRETTY_PRINT));
    }

    public function summary(): array
    {
        $lastBackup = $this->lastBackup();
        $lastBackupAt = $lastBackup['created_at'] ?? null;
        $due = true;
        $daysSince = null;

        if ($lastBackupAt) {
            try {
                $lastDate = new DateTimeImmutable((string) $lastBackupAt);
                $today = new DateTimeImmutable(date('Y-m-d H:i:s'));
                $daysSince = (int) $lastDate->diff($today)->format('%a');
                $due = $daysSince >= 7;
            } catch (Throwable) {
                $due = true;
            }
        }

        return [
            'due'            => $due,
            'last_backup_at' => $lastBackupAt,
            'days_since'     => $daysSince,
            'range'          => $lastBackup['range'] ?? null,
            'order_count'    => $lastBackup['order_count'] ?? null,
        ];
    }

    private function lastBackup(): array
    {
        if (! is_file(self::MARKER_FILE)) {
            return [];
        }

        $data = json_decode((string) file_get_contents(self::MARKER_FILE), true);

        return is_array($data) ? $data : [];
    }
}
