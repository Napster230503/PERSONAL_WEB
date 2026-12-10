<?php

use App\Libraries\ExperienceDate;
use App\Libraries\ExperienceTimeline;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class ExperienceTimelineTest extends CIUnitTestCase
{
    public function testGroupsConnectedRolesAndCountsOverlapsOnce(): void
    {
        $groups = ExperienceTimeline::group([
            $this->row(1, 'PT Orbit', 'Engineer', 'January 2024', 'Juni 2024'),
            $this->row(2, ' pt  orbit ', 'Team Lead', 'Jul 2024', 'Present'),
            $this->row(3, 'PT Orbit', 'Advisor', '2024-09-15', '2025-01-15'),
            $this->row(4, 'PT Orbit', 'Intern', 'Nov 2022', 'Dec 2022'),
            $this->row(5, 'PT Orbit Digital', 'Analyst', '2024-12', '2024-12'),
        ], new DateTimeImmutable('2025-02-10'));

        $this->assertSame(['PT Orbit Digital', 'PT Orbit', 'PT Orbit'], array_column($groups, 'company'));
        $stint = $groups[1];
        $this->assertSame(['Advisor', 'Team Lead', 'Engineer'], array_column($stint['positions'], 'title'));
        $this->assertSame([false, true, false], array_column($stint['positions'], 'current'));
        $this->assertSame('Jan 2024 – Present', $stint['period']);
        $this->assertSame('1 yr 1 mo 10 days', $stint['duration']);
        $this->assertSame('Nov 2022 – Dec 2022', $groups[2]['period']);
        $this->assertSame('2 mos', $groups[2]['duration']);
    }

    public function testKeepsGapsAndUncertainLegacyDatesSeparate(): void
    {
        $groups = ExperienceTimeline::group([
            $this->row(1, 'PT Orbit', 'Engineer', '2024-01-01', '2024-01-10'),
            $this->row(2, 'PT Orbit', 'Designer', '2024-01-12', '2024-01-14'),
            $this->row(3, 'PT Orbit', 'Consultant', 'Sekitar 2024', 'Oktober 2024'),
            $this->row(4, 'PT. Orbit', 'Intern', '2024-01-10', '2024-01-11'),
        ], new DateTimeImmutable('2025-02-10'));

        $this->assertCount(4, $groups);
        $this->assertSame(['3 days', '2 days', '10 days', ''], array_column($groups, 'duration'));
        $this->assertSame('Sekitar 2024 – Oct 2024', $groups[3]['period']);
    }

    public function testHandlesMonthPrecisionAndInvalidDays(): void
    {
        $this->assertSame('2022-10', ExperienceDate::parse('Oktober 2022')?->storageValue());
        $this->assertSame('2024-02-29', ExperienceDate::parse('Feb 2024')?->lastDay()->format('Y-m-d'));
        $this->assertSame('2025-02-12', ExperienceDate::parse('2025-02-12')?->lastDay()->format('Y-m-d'));
        $this->assertNull(ExperienceDate::parse('2025-02-29'));
        $this->assertNull(ExperienceDate::parse('2025-13'));
    }

    private function row(int $id, string $company, string $title, string $start, string $end): array
    {
        return [
            'id_experience' => $id,
            'nama_instansi' => $company,
            'jabatan' => $title,
            'tgl_mulai' => $start,
            'tgl_akhir' => $end,
            'deskripsi' => 'Description for position ' . $id,
        ];
    }
}
