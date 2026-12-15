<?php
// Galing sa ContentController::render() ang mga variable na ito
/** @var array $form */
/** @var string|null $error */
/** @var array $posts */
/** @var array $destinations */
/** @var array $names */

// I-escape lahat ng data bago ipakita (iwas XSS)
$h = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TourismCORE Content</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #ddd; }
        input, select, textarea, button { width: 100%; box-sizing: border-box; padding: .5rem; margin-bottom: .75rem; font: inherit; }
        .error { color: #b00020; }
    </style>
</head>
<body>
    <h1>TourismCORE Content</h1>

    <?php if ($error): ?>
        <p class="error"><?= $h($error) ?></p>
    <?php endif ?>

    <h2>Posts</h2>
    <table>
        <tr><th>ID</th><th>Title</th><th>Destination</th><th>Status</th><th></th></tr>
        <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= $h($post['id']) ?></td>
                <td><?= $h($post['title']) ?></td>
                <td><?= $h($names[$post['destination_id']] ?? '?') ?></td>
                <td><?= $h($post['status']) ?></td>
                <td>
                    <?php if ($post['status'] === 'draft'): ?>
                        <a href="/?edit=<?= $h($post['id']) ?>">Edit</a>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <h2><?= $form['id'] ? 'Edit draft #' . $h($form['id']) : 'New draft' ?></h2>
    <form method="post" action="/">
        <input type="hidden" name="csrf" value="<?= $h($_SESSION['csrf']) ?>">
        <input type="hidden" name="id" value="<?= $h($form['id']) ?>">

        <?php if (!$form['id']): ?>
            <select name="destination_id" required>
                <?php foreach ($destinations as $destination): ?>
                    <option value="<?= $h($destination['id']) ?>" <?= $destination['id'] === $form['destination_id'] ? 'selected' : '' ?>>
                        <?= $h($destination['name']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        <?php endif ?>

        <input name="title" placeholder="Title" value="<?= $h($form['title']) ?>" required>
        <textarea name="content" rows="5" placeholder="Content" required><?= $h($form['content']) ?></textarea>
        <button type="submit">Save draft</button>
        <?php if ($form['id']): ?><a href="/">Cancel</a><?php endif ?>
    </form>
</body>
</html>