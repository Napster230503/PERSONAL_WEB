<?php

use App\Models\admin_side\admin_experience\model_experience;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/** @internal */
final class ExperiencePositionTest extends CIUnitTestCase
{
    private BaseConnection $experienceDb;
    private model_experience $positions;

    protected function setUp(): void
    {
        parent::setUp();

        $settings = config(Database::class)->tests;
        $settings['DBDriver'] = 'SQLite3';
        $settings['DBPrefix'] = '';
        $settings['database'] = ':memory:';
        $settings['DBDebug'] = true;
        $this->experienceDb = Database::connect($settings, false);
        $this->experienceDb->query(
            'CREATE TABLE experience (
                id_experience INTEGER PRIMARY KEY AUTOINCREMENT,
                nama_instansi TEXT NOT NULL,
                jabatan TEXT NOT NULL,
                tgl_mulai TEXT NOT NULL,
                tgl_akhir TEXT,
                deskripsi TEXT,
                created_at TEXT,
                updated_at TEXT
            )'
        );
        $this->positions = new model_experience($this->experienceDb);
    }

    protected function tearDown(): void
    {
        $this->experienceDb->close();
        parent::tearDown();
    }

    public function testParallelRolesStayOpenUntilExplicitlyEnded(): void
    {
        $this->positions->addPosition($this->position('Oracle', 'Mar 2020'), '', '', '');
        $this->positions->addPosition($this->position('Programmer', '2024-05-18'), '1', '', '');

        $this->assertNull($this->positions->find(1)['tgl_akhir']);
        $this->assertNull($this->positions->find(2)['tgl_akhir']);
        $this->positions->endPosition('1', '2025-02-18');
        $this->assertSame('2025-02-18', $this->positions->find(1)['tgl_akhir']);
        $this->assertNull($this->positions->find(2)['tgl_akhir']);

        $this->positions->editPosition('2', $this->position('Lead Programmer', '2024-05-18'));
        $this->assertSame('Lead Programmer', $this->positions->find(2)['jabatan']);
        $this->positions->deletePosition('2');
        $this->assertNull($this->positions->find(2));
        $this->assertCount(1, $this->positions->findAll());
    }

    public function testPromotionEndsOnlyTheSelectedRole(): void
    {
        $this->positions->addPosition($this->position('Oracle', '2019-03'), '', '', '');
        $this->positions->addPosition($this->position('Advisor', '2020-05'), '1', '', '');
        $this->positions->addPosition($this->position('Programmer', '2024-04-01'), '1', '1', '2024-03-31');

        $this->assertSame('2024-03-31', $this->positions->find(1)['tgl_akhir']);
        $this->assertNull($this->positions->find(2)['tgl_akhir']);
        $this->assertSame('PT Orbit', $this->positions->find(3)['nama_instansi']);
        $this->assertNull($this->positions->find(3)['tgl_akhir']);
    }

    public function testDuplicateRollsBackEndOfPreviousRole(): void
    {
        $this->positions->addPosition($this->position('Oracle', '2019-03'), '', '', '');
        $this->positions->addPosition($this->position('Programmer', '2024-04'), '1', '', '');
        $duplicate = $this->position(' programmer ', 'Apr 2024');
        $duplicate['deskripsi'] = 'Changed description';

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('periode yang sama sudah ada');
        try {
            $this->positions->addPosition($duplicate, '1', '1', '2024-03-31');
        } finally {
            $this->assertNull($this->positions->find(1)['tgl_akhir']);
            $this->assertCount(2, $this->positions->findAll());
        }
    }

    private function position(string $role, string $start): array
    {
        return [
            'nama_instansi' => 'PT Orbit',
            'jabatan' => $role,
            'tgl_mulai' => $start,
            'tgl_akhir' => null,
            'deskripsi' => 'Synthetic position',
        ];
    }
}
