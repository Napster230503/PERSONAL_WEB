<?php

use App\Libraries\ProjectCatalog;
use CodeIgniter\Test\CIUnitTestCase;
use Config\ProjectPortfolio;

/** @internal */
final class ProjectCatalogTest extends CIUnitTestCase
{
    private string $directory;
    private ProjectCatalog $catalog;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = sys_get_temp_dir() . '/personal-web-catalog-' . bin2hex(random_bytes(6)) . '/';
        $this->catalog = new ProjectCatalog(new ProjectPortfolio(), $this->directory);
    }

    protected function tearDown(): void
    {
        foreach (['catalog.json', 'catalog.lock'] as $file) {
            if (is_file($this->directory . $file)) {
                unlink($this->directory . $file);
            }
        }
        if (is_dir($this->directory)) {
            rmdir($this->directory);
        }
        parent::tearDown();
    }

    public function testBuiltInProjectsKeepTheirOrderAndKiranaChildren(): void
    {
        $sections = $this->catalog->sections($this->repositories());
        $this->assertSame(['J.A.R.V.I.S.', 'Kirana Megatara Web Portal', 'Baron Multi Niaga Company Profile'], array_column($sections['featured'], 'title'));
        $this->assertCount(3, $sections['featured'][1]['children']);
        $this->assertSame(['PERSONAL_WEB'], array_column($sections['github'], 'title'));
    }

    public function testManualDraftPublishChildrenAndRemoval(): void
    {
        $id = $this->catalog->save(null, ['title' => 'Example Project', 'featured' => true, 'order' => 5], [], null);
        $this->assertFalse($this->catalog->all([])[$id]['published']);
        $this->assertCount(3, $this->catalog->sections([])['featured']);
        $this->catalog->saveChild($id, null, ['title' => 'New child', 'summary' => 'Initial'], []);
        $child = array_key_first($this->catalog->all([])[$id]['children']);
        $this->catalog->saveChild($id, $child, ['title' => 'Updated', 'summary' => 'Revised'], []);
        $this->catalog->publish($id, true, []);
        $this->assertSame('Updated', $this->catalog->sections([])['featured'][0]['children'][$child]['title']);
        $this->catalog->deleteChild($id, $child, []);
        $this->assertSame([], $this->catalog->all([])[$id]['children']);
        $this->catalog->publish($id, false, []);
        $this->assertCount(3, $this->catalog->sections([])['featured']);
        $this->catalog->delete($id, []);
        $this->assertArrayNotHasKey($id, $this->catalog->all([]));
    }

    public function testRefreshKeepsCustomFieldsAndRemovalWithoutPublishingMissingRepositories(): void
    {
        $initial = $this->repositories();
        $id = array_key_first($initial);
        $this->catalog->save($id, [
            'summary' => 'Portfolio description',
            'status' => 'In Development',
            'featured' => true,
            'order' => 3,
        ], $initial, null);
        $refresh = $this->repositories('Changed GitHub description');
        $featured = $this->catalog->sections($refresh)['featured'][0];
        $this->assertSame('Portfolio description', $featured['summary']);
        $this->assertSame('In Development', $featured['status']);
        $this->assertSame([], $this->catalog->sections($refresh)['github']);
        $this->assertArrayNotHasKey($id, $this->catalog->all([]));
        $this->catalog->delete($id, $refresh);
        $this->assertArrayNotHasKey($id, $this->catalog->all($initial));
    }

    private function repositories(string $description = 'Original repository description'): array
    {
        return [
            'gh-fixture-1' => [
                'id' => 'gh-fixture-1', 'name' => 'PERSONAL_WEB', 'url' => 'https://github.com/fixture/PERSONAL_WEB',
                'description' => $description, 'language' => 'PHP', 'topics' => ['portfolio'], 'updated' => '2026-10-01',
                'fork' => false, 'state' => '',
            ],
        ];
    }
}
