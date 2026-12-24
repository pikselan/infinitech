<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

final class ContentRepository
{
    private ?PDO $db = null;
    private bool $databaseAvailable = false;

    public function __construct(?PDO $db = null)
    {
        if ($db instanceof PDO) {
            $this->db = $db;
        } else {
            try {
                $this->db = db();
            } catch (Throwable $exception) {
                $this->db = null;
            }
        }

        if ($this->db instanceof PDO) {
            $this->ensureSeeded();
        }
    }

    public function isDatabaseAvailable(): bool
    {
        return $this->databaseAvailable;
    }

    public function defaults(): array
    {
        return [
            'general' => [
                'site_name' => 'infinitech',
                'domain' => 'infinitech.my.id',
                'tagline' => 'IT consultancy for ambitious businesses',
                'description_en' => 'Infinitech helps businesses turn technology into a clear advantage through strategy, cloud, data, security, and software.',
                'description_id' => 'Infinitech membantu bisnis mengubah teknologi menjadi keunggulan yang jelas melalui strategi, cloud, data, keamanan, dan pengembangan software.',
                'email' => 'hello@infinitech.my.id',
                'phone' => '',
                'location' => 'Bandar Lampung, Indonesia',
                'linkedin' => '',
                'instagram' => '',
            ],
            'home' => [
                'en' => [
                    'hero_eyebrow' => 'INDEPENDENT IT CONSULTANCY',
                    'hero_title' => 'Technology that moves',
                    'hero_accent' => 'your business forward.',
                    'hero_description' => 'Infinitech connects strategy, systems, and people to turn complex technology into practical growth.',
                    'primary_cta' => 'Start a conversation',
                    'secondary_cta' => 'Explore our expertise',
                    'hero_note' => 'Strategy · Systems · Scale',
                    'visual_label' => 'THE INFINITECH APPROACH',
                    'visual_title' => 'Complex systems. Clear next steps.',
                    'visual_text' => 'We make technology feel less like a hurdle and more like a head start.',
                    'visual_status' => 'Built around your goals',
                    'visual_item_one' => 'Discover',
                    'visual_item_two' => 'Deliver',
                    'services_eyebrow' => 'WHAT WE DO',
                    'services_title' => 'Expertise built around your goals.',
                    'services_description' => 'From the first question to the final deployment, we bring the right mix of thinking and making.',
                    'services' => [
                        ['icon' => 'compass', 'title' => 'IT strategy & consulting', 'description' => 'A clear technology roadmap aligned with your business goals, budget, and team.'],
                        ['icon' => 'cloud', 'title' => 'Cloud & infrastructure', 'description' => 'Resilient, scalable infrastructure that helps your team move with confidence.'],
                        ['icon' => 'database', 'title' => 'Data & automation', 'description' => 'Useful data, connected workflows, and automation that gives time back.'],
                        ['icon' => 'shield', 'title' => 'Cybersecurity', 'description' => 'Practical security measures that protect your business without slowing it down.'],
                    ],
                    'work_eyebrow' => 'SELECTED WORK',
                    'work_title' => 'Ideas made real.',
                    'work_description' => 'A selection of ways we help teams turn ambition into useful digital products and systems.',
                    'work_cta' => 'View all capabilities',
                    'about_eyebrow' => 'WHY INFINITECH',
                    'about_title' => 'Big-picture thinking. Hands-on execution.',
                    'about_description' => 'We are a collaborative IT consultancy for teams who want technology to create momentum, not more complexity.',
                    'about_points' => [
                        'Senior thinking, without the layers',
                        'Solutions that fit your reality',
                        'Partnership beyond launch day',
                    ],
                    'about_note' => 'One team from first conversation to long-term growth.',
                    'process_eyebrow' => 'HOW WE WORK',
                    'process_title' => 'Less noise. More momentum.',
                    'process_description' => 'A straightforward process keeps everyone aligned and your project moving.',
                    'process' => [
                        ['number' => '01', 'title' => 'Discover', 'description' => 'We listen, map the challenge, and find the signal in the complexity.'],
                        ['number' => '02', 'title' => 'Design', 'description' => 'We shape a practical roadmap, architecture, and set of priorities together.'],
                        ['number' => '03', 'title' => 'Deliver', 'description' => 'We build, test, and support the solution as it becomes part of your business.'],
                    ],
                    'cta_eyebrow' => 'LET’S WORK TOGETHER',
                    'cta_title' => 'Have a challenge? Let’s make it an opportunity.',
                    'cta_description' => 'Tell us where you want to go. We will help you find a clear way forward.',
                    'cta_button' => 'Start a conversation',
                ],
                'id' => [
                    'hero_eyebrow' => 'KONSULTAN IT INDEPENDEN',
                    'hero_title' => 'Teknologi yang menggerakkan',
                    'hero_accent' => 'bisnis Anda maju.',
                    'hero_description' => 'Infinitech menghubungkan strategi, sistem, dan orang untuk mengubah teknologi kompleks menjadi pertumbuhan yang nyata.',
                    'primary_cta' => 'Mulai percakapan',
                    'secondary_cta' => 'Jelajahi keahlian kami',
                    'hero_note' => 'Strategi · Sistem · Skala',
                    'visual_label' => 'CARA KERJA INFINITECH',
                    'visual_title' => 'Sistem kompleks. Langkah yang jelas.',
                    'visual_text' => 'Kami membuat teknologi terasa lebih seperti pijakan, bukan penghalang.',
                    'visual_status' => 'Dibangun sesuai tujuan Anda',
                    'visual_item_one' => 'Pahami',
                    'visual_item_two' => 'Wujudkan',
                    'services_eyebrow' => 'YANG KAMI LAKUKAN',
                    'services_title' => 'Keahlian yang mengikuti tujuan Anda.',
                    'services_description' => 'Dari pertanyaan pertama hingga peluncuran, kami memadukan pemikiran dan eksekusi yang tepat.',
                    'services' => [
                        ['icon' => 'compass', 'title' => 'Strategi & konsultasi IT', 'description' => 'Peta jalan teknologi yang selaras dengan tujuan, anggaran, dan tim bisnis Anda.'],
                        ['icon' => 'cloud', 'title' => 'Cloud & infrastruktur', 'description' => 'Infrastruktur yang andal dan skalabel agar tim Anda bergerak dengan percaya diri.'],
                        ['icon' => 'database', 'title' => 'Data & otomatisasi', 'description' => 'Data yang bermanfaat, alur kerja yang terhubung, dan otomatisasi yang menghemat waktu.'],
                        ['icon' => 'shield', 'title' => 'Keamanan siber', 'description' => 'Langkah keamanan praktis yang melindungi bisnis tanpa menghambat geraknya.'],
                    ],
                    'work_eyebrow' => 'KARYA PILIHAN',
                    'work_title' => 'Ide menjadi nyata.',
                    'work_description' => 'Beberapa cara kami membantu tim mengubah ambisi menjadi produk dan sistem digital yang bermanfaat.',
                    'work_cta' => 'Lihat semua keahlian',
                    'about_eyebrow' => 'MENGAPA INFINITECH',
                    'about_title' => 'Berpikir besar. Bertindak langsung.',
                    'about_description' => 'Kami adalah konsultan IT kolaboratif untuk tim yang ingin teknologi menciptakan momentum, bukan kompleksitas baru.',
                    'about_points' => [
                        'Pemikiran senior tanpa berlapis-lapis',
                        'Solusi yang sesuai dengan kebutuhan Anda',
                        'Mitra yang terus mendampingi setelah peluncuran',
                    ],
                    'about_note' => 'Satu tim sejak percakapan pertama hingga pertumbuhan jangka panjang.',
                    'process_eyebrow' => 'CARA KAMI BEKERJA',
                    'process_title' => 'Lebih sedikit kebisingan. Lebih banyak momentum.',
                    'process_description' => 'Proses yang sederhana menjaga semua pihak selaras dan proyek tetap bergerak.',
                    'process' => [
                        ['number' => '01', 'title' => 'Pahami', 'description' => 'Kami mendengarkan, memetakan tantangan, dan menemukan inti dari kompleksitas.'],
                        ['number' => '02', 'title' => 'Rancang', 'description' => 'Kami menyusun peta jalan, arsitektur, dan prioritas yang praktis bersama Anda.'],
                        ['number' => '03', 'title' => 'Wujudkan', 'description' => 'Kami membangun, menguji, dan mendukung solusi hingga menjadi bagian dari bisnis Anda.'],
                    ],
                    'cta_eyebrow' => 'AYO BEKERJA SAMA',
                    'cta_title' => 'Punya tantangan? Mari ubah menjadi peluang.',
                    'cta_description' => 'Ceritakan tujuan Anda. Kami akan membantu menemukan jalan yang jelas ke depan.',
                    'cta_button' => 'Mulai percakapan',
                ],
            ],
            'seo' => [
                'title_en' => 'infinitech — IT consultancy for ambitious businesses',
                'title_id' => 'infinitech — Konsultan IT untuk bisnis yang ambisius',
                'description_en' => 'Infinitech is an IT consultancy for strategy, cloud infrastructure, data, cybersecurity, and software that moves your business forward.',
                'description_id' => 'Infinitech adalah konsultan IT untuk strategi, infrastruktur cloud, data, keamanan siber, dan software yang menggerakkan bisnis Anda.',
                'keywords_en' => 'IT consultant, digital transformation, cloud infrastructure, data automation, cybersecurity, software agency Indonesia',
                'keywords_id' => 'konsultan IT, transformasi digital, infrastruktur cloud, otomatisasi data, keamanan siber, agency software Indonesia',
                'og_image' => '/assets/images/og-image.png',
            ],
        ];
    }

    public function settings(): array
    {
        $defaults = $this->defaults();
        $stored = ['general' => [], 'home' => [], 'seo' => []];

        if ($this->databaseAvailable && $this->db instanceof PDO) {
            try {
                $rows = $this->db->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
                foreach ($rows as $row) {
                    $key = (string) $row['setting_key'];
                    if (array_key_exists($key, $stored)) {
                        $decoded = json_decode((string) $row['setting_value'], true);
                        if (is_array($decoded)) {
                            $stored[$key] = $decoded;
                        }
                    }
                }
            } catch (Throwable $exception) {
                $this->databaseAvailable = false;
            }
        }

        return [
            'general' => array_replace($defaults['general'], $stored['general']),
            'home' => array_replace_recursive($defaults['home'], $stored['home']),
            'seo' => array_replace($defaults['seo'], $stored['seo']),
        ];
    }

    public function saveSetting(string $key, array $value): void
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO || !array_key_exists($key, $this->defaults())) {
            throw new RuntimeException('Database is not ready. Please run the schema and try again.');
        }

        $statement = $this->db->prepare(
            'INSERT INTO site_settings (setting_key, setting_value, setting_group, updated_at)
             VALUES (:setting_key, :value, :setting_group, CURRENT_TIMESTAMP)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = CURRENT_TIMESTAMP'
        );
        $statement->execute([
            'setting_key' => $key,
            'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'setting_group' => $key,
        ]);
    }

    public function publicPortfolio(int $limit = 3): array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return $this->defaultPortfolio();
        }

        try {
            $sql = 'SELECT * FROM portfolio_items WHERE published = 1 ORDER BY featured DESC, sort_order ASC, id DESC LIMIT ' . max(1, $limit);
            $rows = $this->db->query($sql)->fetchAll();
            return array_map(fn (array $row): array => $this->mapPortfolio($row), $rows);
        } catch (Throwable $exception) {
            $this->databaseAvailable = false;
            return $this->defaultPortfolio();
        }
    }

    public function allPortfolio(): array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return [];
        }

        try {
            $rows = $this->db->query('SELECT * FROM portfolio_items ORDER BY sort_order ASC, id DESC')->fetchAll();
            return array_map(fn (array $row): array => $this->mapPortfolio($row), $rows);
        } catch (Throwable $exception) {
            $this->databaseAvailable = false;
            return [];
        }
    }

    public function findPortfolio(int $id): ?array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return null;
        }

        $statement = $this->db->prepare('SELECT * FROM portfolio_items WHERE id = ?');
        $statement->execute([$id]);
        $row = $statement->fetch();
        return $row ? $this->mapPortfolio($row) : null;
    }

    public function createPortfolio(array $data): int
    {
        $this->assertDatabase();
        $this->insertPortfolioRow($data);
        return (int) $this->db->lastInsertId();
    }

    public function updatePortfolio(int $id, array $data): void
    {
        $this->assertDatabase();
        $statement = $this->db->prepare(
            'UPDATE portfolio_items SET title_en = :title_en, title_id = :title_id,
             description_en = :description_en, description_id = :description_id, image = :image,
             tags_json = :tags_json, project_url = :project_url, featured = :featured,
             published = :published, sort_order = :sort_order, updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute($this->portfolioParameters($data) + ['id' => $id]);
    }

    public function deletePortfolio(int $id): void
    {
        $this->assertDatabase();
        $statement = $this->db->prepare('DELETE FROM portfolio_items WHERE id = ?');
        $statement->execute([$id]);
    }

    public function allMedia(): array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return [];
        }

        try {
            return $this->db->query('SELECT * FROM media_items ORDER BY created_at DESC, id DESC')->fetchAll();
        } catch (Throwable $exception) {
            $this->databaseAvailable = false;
            return [];
        }
    }

    public function addMedia(array $data): int
    {
        $this->assertDatabase();
        $statement = $this->db->prepare(
            'INSERT INTO media_items (name, filename, original_name, mime_type, size, alt_en, alt_id)
             VALUES (:name, :filename, :original_name, :mime_type, :size, :alt_en, :alt_id)'
        );
        $statement->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function updateMedia(int $id, array $data): void
    {
        $this->assertDatabase();
        $statement = $this->db->prepare('UPDATE media_items SET name = :name, alt_en = :alt_en, alt_id = :alt_id WHERE id = :id');
        $statement->execute([
            'name' => (string) ($data['name'] ?? ''),
            'alt_en' => (string) ($data['alt_en'] ?? ''),
            'alt_id' => (string) ($data['alt_id'] ?? ''),
            'id' => $id,
        ]);
    }

    public function findMedia(int $id): ?array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return null;
        }
        $statement = $this->db->prepare('SELECT * FROM media_items WHERE id = ?');
        $statement->execute([$id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function deleteMedia(int $id): ?string
    {
        $media = $this->findMedia($id);
        if (!$media) {
            return null;
        }
        $this->assertDatabase();
        $statement = $this->db->prepare('DELETE FROM media_items WHERE id = ?');
        $statement->execute([$id]);
        return (string) $media['filename'];
    }

    public function stats(): array
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            return ['portfolio' => 0, 'media' => 0, 'settings' => 0];
        }

        try {
            return [
                'portfolio' => (int) $this->db->query('SELECT COUNT(*) FROM portfolio_items')->fetchColumn(),
                'media' => (int) $this->db->query('SELECT COUNT(*) FROM media_items')->fetchColumn(),
                'settings' => (int) $this->db->query("SELECT COUNT(*) FROM site_settings WHERE setting_key IN ('general', 'home', 'seo')")->fetchColumn(),
            ];
        } catch (Throwable $exception) {
            return ['portfolio' => 0, 'media' => 0, 'settings' => 0];
        }
    }

    public function defaultPortfolio(): array
    {
        return [
            [
                'id' => 1,
                'title_en' => 'Retail, reimagined',
                'title_id' => 'Ritel, direimaginasikan',
                'description_en' => 'A connected commerce foundation for a growing retail team.',
                'description_id' => 'Fondasi komers yang terhubung untuk tim ritel yang terus berkembang.',
                'image' => '/assets/images/portfolio-retail.svg',
                'tags' => ['en' => ['Cloud', 'Commerce'], 'id' => ['Cloud', 'Komers']],
                'project_url' => '',
                'featured' => 1,
                'published' => 1,
                'sort_order' => 1,
            ],
            [
                'id' => 2,
                'title_en' => 'Data into decisions',
                'title_id' => 'Data menjadi keputusan',
                'description_en' => 'A clearer view of performance through connected data and automation.',
                'description_id' => 'Pandangan yang lebih jelas tentang performa melalui data yang terhubung dan otomatisasi.',
                'image' => '/assets/images/portfolio-data.svg',
                'tags' => ['en' => ['Data', 'Automation'], 'id' => ['Data', 'Otomatisasi']],
                'project_url' => '',
                'featured' => 1,
                'published' => 1,
                'sort_order' => 2,
            ],
            [
                'id' => 3,
                'title_en' => 'Security by design',
                'title_id' => 'Keamanan sejak rancangan',
                'description_en' => 'A practical security roadmap for a business ready to scale.',
                'description_id' => 'Peta jalan keamanan praktis untuk bisnis yang siap bertumbuh.',
                'image' => '/assets/images/portfolio-security.svg',
                'tags' => ['en' => ['Security', 'Strategy'], 'id' => ['Keamanan', 'Strategi']],
                'project_url' => '',
                'featured' => 1,
                'published' => 1,
                'sort_order' => 3,
            ],
        ];
    }

    private function ensureSeeded(): void
    {
        try {
            $statement = $this->db->query("SELECT setting_value FROM site_settings WHERE setting_key = 'seed_version'");
            if ($statement->fetch()) {
                $this->databaseAvailable = true;
                return;
            }

            $this->db->beginTransaction();
            $setting = $this->db->prepare(
                'INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES (:setting_key, :value, :setting_group)'
            );
            foreach ($this->defaults() as $key => $value) {
                $setting->execute([
                    'setting_key' => $key,
                    'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'setting_group' => $key,
                ]);
            }
            foreach ($this->defaultPortfolio() as $item) {
                $this->insertPortfolioRow($item);
            }
            $this->db->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES ('seed_version', '1', 'system')")->execute();
            $this->db->commit();
            $this->databaseAvailable = true;
        } catch (Throwable $exception) {
            if ($this->db instanceof PDO && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            $this->databaseAvailable = false;
        }
    }

    private function assertDatabase(): void
    {
        if (!$this->databaseAvailable || !$this->db instanceof PDO) {
            throw new RuntimeException('Database is not ready. Please run the schema and try again.');
        }
    }

    private function insertPortfolioRow(array $data): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO portfolio_items (title_en, title_id, description_en, description_id, image, tags_json, project_url, featured, published, sort_order)
             VALUES (:title_en, :title_id, :description_en, :description_id, :image, :tags_json, :project_url, :featured, :published, :sort_order)'
        );
        $statement->execute($this->portfolioParameters($data));
    }

    private function portfolioParameters(array $data): array
    {
        $tags = $data['tags'] ?? ['en' => [], 'id' => []];
        return [
            'title_en' => (string) ($data['title_en'] ?? ''),
            'title_id' => (string) ($data['title_id'] ?? ''),
            'description_en' => (string) ($data['description_en'] ?? ''),
            'description_id' => (string) ($data['description_id'] ?? ''),
            'image' => (string) ($data['image'] ?? ''),
            'tags_json' => json_encode($tags, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'project_url' => (string) ($data['project_url'] ?? ''),
            'featured' => !empty($data['featured']) ? 1 : 0,
            'published' => !empty($data['published']) ? 1 : 0,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }

    private function mapPortfolio(array $row): array
    {
        $tags = json_decode((string) ($row['tags_json'] ?? '{}'), true);
        if (!is_array($tags)) {
            $tags = ['en' => [], 'id' => []];
        }
        $row['tags'] = [
            'en' => is_array($tags['en'] ?? null) ? $tags['en'] : [],
            'id' => is_array($tags['id'] ?? null) ? $tags['id'] : [],
        ];
        $row['image'] = is_safe_image_url((string) ($row['image'] ?? ''))
            ? (string) $row['image']
            : '/assets/images/portfolio-retail.svg';
        unset($row['tags_json']);
        return $row;
    }
}
