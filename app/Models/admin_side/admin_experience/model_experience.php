<?php

namespace App\Models\admin_side\admin_experience;

use App\Libraries\ExperienceDate;
use App\Libraries\ExperienceTimeline;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Model;
use DomainException;
use Throwable;

class model_experience extends Model
{
    protected $table = 'experience';
    protected $primaryKey = 'id_experience';
    protected $allowedFields = ['tgl_mulai', 'tgl_akhir', 'nama_instansi', 'jabatan', 'deskripsi'];
    protected $useTimestamps = true;

    public function addPosition(array $input, string $companyPositionId, string $previousId, string $previousEnd): void
    {
        $this->changePosition(function () use ($input, $companyPositionId, $previousId, $previousEnd): void {
            $rows = $this->findAll();
            if ($companyPositionId !== '') {
                $company = $this->getPosition($companyPositionId, $rows);
                $input['nama_instansi'] = (string) $company['nama_instansi'];
            }

            $data = $this->validatePosition($input);
            if ($companyPositionId === '' && $this->companyExists($rows, $data['nama_instansi'])) {
                throw new DomainException('Perusahaan sudah terdaftar. Gunakan Tambah jabatan.');
            }
            if ($previousId !== '') {
                if ($companyPositionId === '') {
                    throw new DomainException('Pilih perusahaan existing untuk mengakhiri jabatan sebelumnya.');
                }
                $previous = $this->getPosition($previousId, $rows);
                if (ExperienceTimeline::nameKey($data['nama_instansi']) !== ExperienceTimeline::nameKey((string) $previous['nama_instansi'])) {
                    throw new DomainException('Jabatan sebelumnya harus berasal dari perusahaan yang sama.');
                }
                $rows = $this->finishPosition($previous, $previousEnd, $rows);
            }

            $this->checkDuplicate($data, $rows);
            if ($this->insert($data, false) === false) {
                throw new DatabaseException('Penambahan jabatan gagal.');
            }
        });
    }

    public function editPosition(string $id, array $input): void
    {
        $this->changePosition(function () use ($id, $input): void {
            $rows = $this->findAll();
            $existing = $this->getPosition($id, $rows);
            $data = $this->validatePosition($input, $existing);
            if ($this->positionKey($data) !== $this->positionKey($existing)) {
                $this->checkDuplicate($data, $rows, $id);
            }
            if (! $this->update($id, $data)) {
                throw new DatabaseException('Perubahan jabatan gagal.');
            }
        });
    }

    public function endPosition(string $id, string $end): void
    {
        $this->changePosition(function () use ($id, $end): void {
            $rows = $this->findAll();
            $this->finishPosition($this->getPosition($id, $rows), $end, $rows);
        });
    }

    public function deletePosition(string $id): void
    {
        $this->changePosition(function () use ($id): void {
            if (! $this->delete($id)) {
                throw new DatabaseException('Penghapusan jabatan gagal.');
            }
            if ($this->affectedRows() === 0) {
                throw new DomainException('Jabatan tidak ditemukan atau sudah dihapus.');
            }
        });
    }

    private function validatePosition(array $data, ?array $existing = null): array
    {
        foreach (['nama_instansi' => 'Nama perusahaan', 'jabatan' => 'Jabatan'] as $field => $label) {
            if (ExperienceTimeline::nameKey($data[$field]) === '' && $data[$field] !== ($existing[$field] ?? null)) {
                throw new DomainException($label . ' wajib diisi.');
            }
            if (mb_strlen($data[$field]) > 255) {
                throw new DomainException($label . ' maksimal 255 karakter.');
            }
        }
        if (strlen($data['deskripsi']) > 65535) {
            throw new DomainException('Deskripsi terlalu panjang.');
        }

        $start = ExperienceDate::parse($data['tgl_mulai']);
        $end = ExperienceDate::parse((string) $data['tgl_akhir']);
        if ($start === null && $data['tgl_mulai'] !== ($existing['tgl_mulai'] ?? null)) {
            throw new DomainException('Isi tanggal mulai dengan format YYYY-MM-DD atau YYYY-MM.');
        }
        if ($data['tgl_akhir'] !== null && $end === null && $data['tgl_akhir'] !== ($existing['tgl_akhir'] ?? null)) {
            throw new DomainException('Isi tanggal akhir yang valid atau pilih Masih bekerja.');
        }
        if ($start !== null && $end !== null && $end->lastDay() < $start->firstDay) {
            $datesUnchanged = $data['tgl_mulai'] === ($existing['tgl_mulai'] ?? null)
                && $data['tgl_akhir'] === ($existing['tgl_akhir'] ?? null);
            if (! $datesUnchanged) {
                throw new DomainException('Tanggal akhir harus sama dengan atau setelah tanggal mulai.');
            }
        }

        if ($start !== null && $data['tgl_mulai'] !== ($existing['tgl_mulai'] ?? null)) {
            $data['tgl_mulai'] = $start->storageValue();
        }
        if ($end !== null && $data['tgl_akhir'] !== ($existing['tgl_akhir'] ?? null)) {
            $data['tgl_akhir'] = $end->storageValue();
        }
        if ($data['tgl_akhir'] === null && $existing !== null && ExperienceDate::isOpenEnd((string) $existing['tgl_akhir'])) {
            $data['tgl_akhir'] = $existing['tgl_akhir'];
        }

        return $data;
    }

    private function finishPosition(array $position, string $end, array $rows): array
    {
        if (! ExperienceDate::isOpenEnd((string) $position['tgl_akhir'])) {
            throw new DomainException('Jabatan tersebut sudah memiliki tanggal akhir.');
        }

        $endDate = ExperienceDate::parse($end);
        if ($endDate === null) {
            throw new DomainException('Isi tanggal akhir dengan format YYYY-MM-DD atau YYYY-MM.');
        }
        $start = ExperienceDate::parse((string) $position['tgl_mulai']);
        if ($start !== null && $endDate->lastDay() < $start->firstDay) {
            throw new DomainException('Tanggal akhir harus sama dengan atau setelah tanggal mulai jabatan.');
        }

        $id = (string) $position['id_experience'];
        $position['tgl_akhir'] = $endDate->storageValue();
        $this->checkDuplicate($position, $rows, $id);
        if (! $this->update($id, ['tgl_akhir' => $position['tgl_akhir']])) {
            throw new DatabaseException('Pengakhiran jabatan gagal.');
        }

        foreach ($rows as &$row) {
            if ((string) $row['id_experience'] === $id) {
                $row = $position;
                break;
            }
        }

        return $rows;
    }

    private function getPosition(string $id, array $rows): array
    {
        foreach ($rows as $row) {
            if ((string) $row['id_experience'] === $id) {
                return $row;
            }
        }

        throw new DomainException('Jabatan tidak ditemukan. Muat ulang daftar dan pilih kembali.');
    }

    private function companyExists(array $rows, string $company): bool
    {
        $key = ExperienceTimeline::nameKey($company);
        foreach ($rows as $row) {
            if (ExperienceTimeline::nameKey((string) $row['nama_instansi']) === $key) {
                return true;
            }
        }

        return false;
    }

    private function checkDuplicate(array $candidate, array $rows, ?string $exceptId = null): void
    {
        $key = $this->positionKey($candidate);
        foreach ($rows as $row) {
            if ((string) $row['id_experience'] !== $exceptId && $this->positionKey($row) === $key) {
                throw new DomainException('Jabatan dengan perusahaan, posisi, dan periode yang sama sudah ada.');
            }
        }
    }

    private function positionKey(array $row): array
    {
        $startText = (string) $row['tgl_mulai'];
        $endText = (string) $row['tgl_akhir'];
        $start = ExperienceDate::parse($startText);
        $end = ExperienceDate::parse($endText);

        return [
            ExperienceTimeline::nameKey((string) $row['nama_instansi']),
            ExperienceTimeline::nameKey((string) $row['jabatan']),
            $start?->firstDay->format('Y-m-d') ?? ExperienceTimeline::nameKey($startText),
            ExperienceDate::isOpenEnd($endText) ? '' : ($end?->lastDay()->format('Y-m-d') ?? ExperienceTimeline::nameKey($endText)),
        ];
    }

    private function changePosition(callable $change): void
    {
        $lock = null;
        // Serialize the duplicate check and write across app connections sharing the existing table.
        if ($this->db->getPlatform() === 'MySQLi') {
            $lock = hash('sha256', $this->db->getDatabase() . ':' . $this->db->prefixTable($this->table));
            $result = $this->db->query('SELECT GET_LOCK(?, 5) AS acquired', [$lock]);
            if ($result === false || (int) $result->getRow('acquired') !== 1) {
                throw new DatabaseException('Kunci perubahan pengalaman tidak tersedia.');
            }
        }

        try {
            if (! $this->db->transBegin()) {
                throw new DatabaseException('Transaksi perubahan pengalaman gagal dimulai.');
            }

            try {
                $change();
                if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                    throw new DatabaseException('Transaksi perubahan pengalaman gagal disimpan.');
                }
            } catch (Throwable $failure) {
                $this->db->transRollback();
                $this->db->resetTransStatus();

                throw $failure;
            }
        } finally {
            if ($lock !== null) {
                try {
                    $this->db->query('SELECT RELEASE_LOCK(?)', [$lock]);
                } catch (DatabaseException) {
                    log_message('error', 'Kunci perubahan pengalaman gagal dilepas.');
                }
            }
        }
    }
}
