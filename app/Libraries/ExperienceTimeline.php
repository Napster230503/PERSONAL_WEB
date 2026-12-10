<?php

namespace App\Libraries;

use DateTimeImmutable;

final class ExperienceTimeline
{
    public static function nameKey(string $name): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $name) ?? $name));
    }

    public static function group(array $rows, ?DateTimeImmutable $today = null): array
    {
        $today = ($today ?? new DateTimeImmutable('today'))->setTime(0, 0);
        $companies = [];
        $groups = [];

        foreach ($rows as $row) {
            $position = self::position($row, $today);
            $company = self::nameKey($position['company']);

            // Incomplete periods cannot establish continuity with another role.
            if ($company === '' || $position['start'] === null || $position['end'] === null
                || $position['start'] > $position['end']) {
                $groups[] = self::stint([$position], $position, $position, $today, false);
                continue;
            }

            $companies[$company][] = $position;
        }

        foreach ($companies as $positions) {
            usort($positions, static fn (array $a, array $b): int => $a['start'] <=> $b['start']);
            $stint = [];
            $first = $last = $positions[0];

            foreach ($positions as $position) {
                if ($position['start'] > $last['end']->modify('+1 day')) {
                    $groups[] = self::stint($stint, $first, $last, $today, true);
                    $stint = [];
                    $first = $last = $position;
                }
                $stint[] = $position;
                if ($position['end'] > $last['end'] || ($position['end'] == $last['end'] && $position['open'])) {
                    $last = $position;
                }
            }

            $groups[] = self::stint($stint, $first, $last, $today, true);
        }

        usort($groups, static fn (array $a, array $b): int =>
            self::newestFirst($a['positions'][0], $b['positions'][0])
        );

        return $groups;
    }

    private static function position(array $row, DateTimeImmutable $today): array
    {
        $startText = trim((string) $row['tgl_mulai']);
        $endText = trim((string) $row['tgl_akhir']);
        $startDate = ExperienceDate::parse($startText);
        $endDate = ExperienceDate::parse($endText);
        $open = ExperienceDate::isOpenEnd($endText);
        $start = $startDate?->firstDay;
        $end = $open ? $today : $endDate?->lastDay();
        $current = $start !== null && $start <= $today && $end !== null && $end >= $today;
        $startLabel = $startDate?->label() ?? $startText;
        $endLabel = $open ? ($start !== null && $start > $today ? '' : 'Present') : ($endDate?->label() ?? $endText);

        return [
            'id' => (int) $row['id_experience'],
            'company' => trim((string) $row['nama_instansi']),
            'title' => trim((string) $row['jabatan']),
            'description' => trim((string) $row['deskripsi']),
            'start' => $start,
            'end' => $end,
            'open' => $open,
            'current' => $current,
            'startLabel' => $startLabel,
            'endLabel' => $endLabel,
            'period' => self::period($startLabel, $endLabel),
        ];
    }

    private static function stint(
        array $positions,
        array $first,
        array $last,
        DateTimeImmutable $today,
        bool $hasKnownBounds,
    ): array {
        usort($positions, self::newestFirst(...));
        $duration = '';
        if ($hasKnownBounds && $first['start'] <= $today) {
            // Each stint is a continuous union of intervals, including each position's last day.
            $workedThrough = min($last['end'], $today);
            $elapsed = $first['start']->diff($workedThrough->modify('+1 day'));
            $parts = [];
            foreach (['y' => 'yr', 'm' => 'mo', 'd' => 'day'] as $unit => $label) {
                $amount = $elapsed->{$unit};
                if ($amount > 0) {
                    $parts[] = $amount . ' ' . $label . ($amount === 1 ? '' : 's');
                }
            }
            $duration = implode(' ', $parts);
        }

        return [
            'company' => $first['company'] ?: 'Work Experience',
            'period' => self::period(
                $first['startLabel'],
                in_array('Present', array_column($positions, 'endLabel'), true) ? 'Present' : $last['endLabel'],
            ),
            'duration' => $duration,
            'positions' => $positions,
        ];
    }

    private static function newestFirst(array $a, array $b): int
    {
        return ($b['start'] <=> $a['start']) ?: ($b['id'] <=> $a['id']);
    }

    private static function period(string $start, string $end): string
    {
        return implode(' – ', array_filter([$start, $end], static fn (string $label): bool => $label !== ''));
    }
}
