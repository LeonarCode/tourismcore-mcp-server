<?php

declare(strict_types=1);

require_once __DIR__ . '/../services/ContentService.php';

use Mcp\Server\Exception\ToolCallException;

/** Web requests: basahin ang input, tawagin ang service, ipakita ang view. */
final class ContentController
{
    private const EMPTY_FORM = ['id' => 0, 'destination_id' => 0, 'title' => '', 'content' => ''];

    private ContentService $service;

    public function __construct()
    {
        $this->service = new ContentService();
    }

    /** GET: listahan at form (may ?edit=ID kapag nag-e-edit) */
    public function index(): void
    {
        if (!isset($_GET['edit'])) {
            $this->render();
            return;
        }

        try {
            $post = $this->service->getPost((int) $_GET['edit']);
        } catch (ToolCallException $e) {
            $this->render(error: $e->getMessage());
            return;
        }

        if ($post['status'] !== 'draft') {
            $this->render(error: 'Drafts lang ang puwedeng i-edit.');
            return;
        }

        $this->render($post);
    }

    /** POST: gumawa o mag-update ng draft */
    public function save(): void
    {
        $this->verifyCsrf();

        $form = [
            'id'             => (int) ($_POST['id'] ?? 0),
            'destination_id' => (int) ($_POST['destination_id'] ?? 0),
            'title'          => (string) ($_POST['title'] ?? ''),
            'content'        => (string) ($_POST['content'] ?? ''),
        ];

        try {
            if ($form['id'] > 0) {
                $this->service->updateDraft($form['id'], $form['title'], $form['content']);
            } else {
                $this->service->createDraft($form['destination_id'], $form['title'], $form['content']);
            }
        } catch (ToolCallException $e) {
            $this->render($form, $e->getMessage());
            return;
        }

        header('Location: /');
    }

    private function render(array $form = self::EMPTY_FORM, ?string $error = null): void
    {
        $destinations = $this->service->listDestinations();
        $names = array_column($destinations, 'name', 'id');
        $posts = $this->service->listPosts();

        require __DIR__ . '/../../views/home.php';
    }

    private function verifyCsrf(): void
    {
        if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(403);
            exit('Invalid request.');
        }
    }
}