<?php
declare(strict_types=1);

namespace App\Storage;

class BlogRepository
{
    public function __construct(private string $filePath) {}

    private function readAll(): array
    {
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }

        $content = file_get_contents($this->filePath);
        $data = json_decode($content ?: '[]', true);

        return is_array($data) ? $data : [];
    }

    private function writeAll(array $blogs): void
    {
        file_put_contents(
            $this->filePath,
            json_encode(array_values($blogs), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    public function all(): array
    {
        return $this->readAll();
    }

    public function findById(int $id): ?array
    {
        foreach ($this->readAll() as $blog) {
            if ((int)$blog['id'] === $id) return $blog;
        }
        return null;
    }

    public function create(array $data): array
    {
        $blogs = $this->readAll();
        $nextId = empty($blogs) ? 1 : (max(array_column($blogs, 'id')) + 1);

        $now = gmdate('c');

        $blog = [
            'id' => $nextId,
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'createdAt' => $now,
            'updatedAt' => $now
        ];

        $blogs[] = $blog;
        $this->writeAll($blogs);

        return $blog;
    }

    public function update(int $id, array $data): ?array
    {
        $blogs = $this->readAll();

        foreach ($blogs as $i => $blog) {
            if ((int)$blog['id'] !== $id) continue;

            $blogs[$i]['title'] = $data['title'];
            $blogs[$i]['description'] = $data['description'];
            $blogs[$i]['category'] = $data['category'];
            $blogs[$i]['updatedAt'] = gmdate('c');

            $this->writeAll($blogs);
            return $blogs[$i];
        }

        return null;
    }
}
