<?php

namespace App\Controllers\admin_side\admin_experience;

use App\Controllers\BaseController;
use App\Libraries\ExperienceDate;
use App\Libraries\ExperienceTimeline;
use App\Models\admin_side\admin_experience\model_experience;
use CodeIgniter\Database\Exceptions\DatabaseException;
use DomainException;

class controller_experience extends BaseController
{
    protected model_experience $experienceModel;

    public function __construct()
    {
        $this->experienceModel = new model_experience();
    }

    public function index()
    {
        $positions = $this->experienceModel->orderBy('id_experience', 'ASC')->findAll();
        $companies = [];
        $companyKeys = [];

        foreach ($positions as &$position) {
            $position['open'] = ExperienceDate::isOpenEnd((string) $position['tgl_akhir']);
            $company = (string) $position['nama_instansi'];
            $key = ExperienceTimeline::nameKey($company);
            if ($key === '') {
                continue;
            }
            if (! isset($companyKeys[$key])) {
                $companyKeys[$key] = (string) $position['id_experience'];
                $companies[$companyKeys[$key]] = ['name' => $company, 'openPositions' => []];
            }
            if ($position['open']) {
                $companies[$companyKeys[$key]]['openPositions'][] = [
                    'id' => (string) $position['id_experience'],
                    'title' => $position['jabatan'],
                    'start' => $position['tgl_mulai'],
                ];
            }
        }
        unset($position);

        uasort($companies, static fn (array $a, array $b): int => strnatcasecmp($a['name'], $b['name']));

        return view('admin_side/admin_experience/admin_experience', [
            'title' => 'Manage Experience',
            'experience' => $positions,
            'companies' => $companies,
            'addingPosition' => $companies !== [] && $this->request->getGet('mode') === 'position',
        ]);
    }

    public function save()
    {
        return $this->change('Jabatan berhasil ditambahkan.', function (): void {
            $fields = $this->input('company_position_id', 'previous_position_id', 'previous_end_date');
            $this->experienceModel->addPosition(
                $this->positionInput(),
                $fields['company_position_id'],
                $fields['previous_position_id'],
                $fields['previous_end_date'],
            );
        });
    }

    public function update(string $id)
    {
        return $this->change('Jabatan berhasil diperbarui.', function () use ($id): void {
            $this->experienceModel->editPosition($id, $this->positionInput());
        });
    }

    public function end(string $id)
    {
        return $this->change('Jabatan berhasil diakhiri.', function () use ($id): void {
            $this->experienceModel->endPosition($id, $this->input('end_date')['end_date']);
        });
    }

    public function delete(string $id)
    {
        return $this->change('Jabatan berhasil dihapus.', function () use ($id): void {
            $this->experienceModel->deletePosition($id);
        });
    }

    private function positionInput(): array
    {
        $data = $this->input('nama_instansi', 'jabatan', 'tgl_mulai', 'tgl_akhir', 'deskripsi', 'currently_working');
        if (! in_array($data['currently_working'], ['', '1'], true)) {
            throw new DomainException('Status jabatan tidak valid.');
        }
        if ($data['currently_working'] === '1'
            || ($data['tgl_akhir'] !== '' && ExperienceDate::isOpenEnd($data['tgl_akhir']))) {
            $data['tgl_akhir'] = null;
        }
        unset($data['currently_working']);

        return $data;
    }

    private function input(string ...$fields): array
    {
        $data = [];
        foreach ($fields as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null && ! is_string($value)) {
                throw new DomainException('Isian pengalaman tidak valid.');
            }
            $data[$field] = trim((string) $value);
        }

        return $data;
    }

    private function change(string $message, callable $action)
    {
        $redirect = redirect()->to(base_url('admin/experience'));

        try {
            $action();
        } catch (DomainException $failure) {
            return $redirect->with('error', $failure->getMessage());
        } catch (DatabaseException) {
            return $redirect->with('error', 'Perubahan pengalaman gagal disimpan. Silakan coba lagi.');
        }

        return $redirect->with('success', $message);
    }
}
