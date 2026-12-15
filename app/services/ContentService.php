<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/ContentModel.php';

use Mcp\Server\Exception\ToolCallException;

/** Business logic: validation at rules. Walang SQL dito. */
final class ContentService
{
    private ContentModel $model;

    public function __construct()
    {
        $this->model = new ContentModel();
    }

    /**
     * @param string $keyword Optional filter by name or location
     */
    public function listDestinations(string $keyword = ''): array
    {
        return $this->model->searchDestinations($keyword);
    }

    /**
     * @param int $id Destination id
     */
    public function getDestination(int $id): array
    {
        return $this->model->findDestination($id)
            ?? throw new ToolCallException("Destination #$id not found.");
    }

    /**
     * @param string $status Optional: draft, planned, or published
     */
    public function listPosts(string $status = ''): array
    {
        return $this->model->getPosts($status);
    }

    /**
     * @param int $id Post id
     */
    public function getPost(int $id): array
    {
        return $this->model->findPost($id)
            ?? throw new ToolCallException("Post #$id not found.");
    }

    /**
     * @param int    $destination_id Destination the post is about
     * @param string $title          Post title
     * @param string $content        Post body
     */
    public function createDraft(int $destination_id, string $title, string $content): array
    {
        $this->getDestination($destination_id); // dapat existing ang destination
        $this->requireText($title, 'title');
        $this->requireText($content, 'content');

        $id = $this->model->insertPost($destination_id, $title, $content);

        return $this->getPost($id);
    }

    /**
     * @param int     $id      Draft post id
     * @param ?string $title   New title
     * @param ?string $content New content
     */
    public function updateDraft(int $id, ?string $title = null, ?string $content = null): array
    {
        $post = $this->getPost($id);

        if ($post['status'] !== 'draft') {
            throw new ToolCallException("Post #$id is '{$post['status']}'. Drafts lang ang puwedeng i-edit.");
        }

        $title ??= $post['title'];
        $content ??= $post['content'];
        $this->requireText($title, 'title');
        $this->requireText($content, 'content');

        $this->model->updatePost($id, $title, $content);

        return $this->getPost($id);
    }

    private function requireText(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new ToolCallException("'$field' is required.");
        }
    }
}