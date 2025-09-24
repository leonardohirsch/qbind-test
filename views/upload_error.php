<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title ?? 'Error', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
    <h1><?= htmlspecialchars(_('Upload error'), ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="error"><?= htmlspecialchars($msg ?? _('Unknown error'), ENT_QUOTES, 'UTF-8') ?></p>

    <p>
        <a href="<?= htmlspecialchars(($base_path ?: '') . '/vat/upload', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(_('Back'), ENT_QUOTES, 'UTF-8') ?>
        </a>
    </p>
</body>

</html>