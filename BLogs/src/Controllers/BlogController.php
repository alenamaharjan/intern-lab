<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Storage\BlogRepository;

class BlogController
{
    public function __construct(private BlogRepository $repo) {}

    // GET /api/blogs
    public function index(): void
    {
        Response::json($this->repo->all(), 200);
    }

    // GET /api/blogs/{id}
    public function show(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) Response::json(['message' => 'Invalid ID'], 400);

        $blog = $this->repo->findById($id);
        if (!$blog) Response::json(['message' => 'Blog not found'], 404);

        Response::json($blog, 200);
    }

    // POST /api/blogs
    public function store(): void
    {
        $data = Request::json();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            Response::json(['errors' => $errors], 422);
        }

        $created = $this->repo->create($data);
        Response::json($created, 201);
    }

    // PUT /api/blogs/{id}
    public function update(array $params): void
    {
        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) Response::json(['message' => 'Invalid ID'], 400);

        $data = Request::json();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            Response::json(['errors' => $errors], 422);
        }

        $updated = $this->repo->update($id, $data);
        if (!$updated) Response::json(['message' => 'Blog not found'], 404);

        Response::json($updated, 200);
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (!isset($data['title']) || !is_string($data['title']) || trim($data['title']) === '') {
            $errors['title'] = 'title is required';
        }

        if (!isset($data['description']) || !is_string($data['description']) || trim($data['description']) === '') {
            $errors['description'] = 'description is required';
        }

        if (!isset($data['category']) || !is_string($data['category']) || trim($data['category']) === '') {
            $errors['category'] = 'category is required (single string)';
        }

        // Ensure only one category
        if (isset($data['category']) && is_array($data['category'])) {
            $errors['category'] = 'category must be a single string (one category only)';
        }

        return $errors;
    }
}
