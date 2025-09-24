<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title ?? 'Upload VAT CSV', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
    <h1><?= htmlspecialchars(_('Upload VAT CSV'), ENT_QUOTES, 'UTF-8') ?></h1>

    <form method="POST" enctype="multipart/form-data"
        action="<?= htmlspecialchars(($base_path ?: '') . '/upload', ENT_QUOTES, 'UTF-8') ?>">
        <input type="file" name="file" accept=".csv" required />
        <button type="submit"><?= htmlspecialchars(_('Upload'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>

    <p style="margin-top:25px">
        <a href="<?= htmlspecialchars(($base_path ?: '') . '/results', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(_('View results'), ENT_QUOTES, 'UTF-8') ?>
        </a>
    </p>
</body>

</html>