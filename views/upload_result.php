<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title ?? 'Import result', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        th,
        td {
            border: 1px solid;
            padding: 5px 10px;
            text-align: left;
            vertical-align: top
        }
    </style>
</head>

<body>
    <h1><?= htmlspecialchars(_('Import result'), ENT_QUOTES, 'UTF-8') ?></h1>

    <ul>
        <li><?= htmlspecialchars(_('Total'), ENT_QUOTES, 'UTF-8') ?>: <?= (int) ($import_result['total'] ?? 0) ?></li>
        <li><?= htmlspecialchars(_('Valid'), ENT_QUOTES, 'UTF-8') ?>: <?= (int) ($import_result['valid'] ?? 0) ?></li>
        <li><?= htmlspecialchars(_('Corrected'), ENT_QUOTES, 'UTF-8') ?>:
            <?= (int) ($import_result['corrected'] ?? 0) ?>
        </li>
        <li><?= htmlspecialchars(_('Invalid'), ENT_QUOTES, 'UTF-8') ?>: <?= (int) ($import_result['invalid'] ?? 0) ?>
        </li>
        <li><?= htmlspecialchars(_('Skipped'), ENT_QUOTES, 'UTF-8') ?>: <?= (int) ($import_result['skipped'] ?? 0) ?>
        </li>
    </ul>

    <?php if (!empty($import_result['errors'])): ?>
        <h2><?= htmlspecialchars(_('Errors'), ENT_QUOTES, 'UTF-8') ?></h2>
        <table>
            <thead>
                <tr>
                    <th><?= htmlspecialchars(_('Line'), ENT_QUOTES, 'UTF-8') ?></th>
                    <th><?= htmlspecialchars(_('Message'), ENT_QUOTES, 'UTF-8') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($import_result['errors'] as $error): ?>
                    <tr>
                        <td><?= (int) ($error['line'] ?? 0) ?></td>
                        <td><?= htmlspecialchars((string) ($error['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p style="margin-top:25px">
        <a href="<?= htmlspecialchars(($base_path ?: '') . '/results', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(_('View results'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        ·
        <a href="<?= htmlspecialchars(($base_path ?: '') . '/upload', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(_('Upload another file'), ENT_QUOTES, 'UTF-8') ?>
        </a>
    </p>
</body>

</html>