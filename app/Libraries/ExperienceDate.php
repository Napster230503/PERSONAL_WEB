<?php

namespace App\Libraries;

use DateTimeImmutable;

final class ExperienceDate
{
    private const MONTHS = [
        'jan' => 1, 'january' => 1, 'januari' => 1,
        'feb' => 2, 'february' => 2, 'februari' => 2,
        'mar' => 3, 'march' => 3, 'maret' => 3,
        'apr' => 4, 'april' => 4,
        'may' => 5, 'mei' => 5,
        'jun' => 6, 'june' => 6, 'juni' => 6,
        'jul' => 7, 'july' => 7, 'juli' => 7,
        'aug' => 8, 'august' => 8, 'agu' => 8, 'ags' => 8, 'agustus' => 8,
        'sep' => 9, 'sept' => 9, 'september' => 9,
        'oct' => 10, 'october' => 10, 'okt' => 10, 'oktober' => 10,
        'nov' => 11, 'november' => 11,
        'dec' => 12, 'december' => 12, 'des' => 12, 'desember' => 12,
    ];

    private function __construct(
        public readonly DateTimeImmutable $firstDay,
        private readonly bool $monthOnly,
    ) {
    }

    public static function parse(string $value): ?self
    {
        $value = mb_strtolower(trim($value));

        if (preg_match('/\A(\d{4})-(\d{2})(?:-(\d{2}))?\z/', $value, $parts)) {
            $year = (int) $parts[1];
            $month = (int) $parts[2];
            $day = isset($parts[3]) ? (int) $parts[3] : null;
        } elseif (preg_match('/\A([a-z]+)\.?\s+(\d{4})\z/', $value, $parts)) {
            $year = (int) $parts[2];
            $month = self::MONTHS[$parts[1]] ?? 0;
            $day = null;
        } else {
            return null;
        }

        if (! checkdate($month, $day ?? 1, $year)) {
            return null;
        }

        return new self(
            new DateTimeImmutable(sprintf('%04d-%02d-%02d', $year, $month, $day ?? 1)),
            $day === null,
        );
    }

    public static function isOpenEnd(string $value): bool
    {
        return in_array(mb_strtolower(trim($value)), [
            '', 'present', 'current', 'now', 'sekarang', 'masih bekerja', 'saat ini', 'sampai sekarang', 'hingga saat ini',
        ], true);
    }

    public function lastDay(): DateTimeImmutable
    {
        return $this->monthOnly ? $this->firstDay->modify('last day of this month') : $this->firstDay;
    }

    public function label(): string
    {
        return $this->firstDay->format($this->monthOnly ? 'M Y' : 'j M Y');
    }

    public function storageValue(): string
    {
        return $this->firstDay->format($this->monthOnly ? 'Y-m' : 'Y-m-d');
    }
}
