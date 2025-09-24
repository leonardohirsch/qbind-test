<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title ?? 'VAT Test', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        label {
            display: block;
        }

        .card {
            border: 1px solid;
            padding: 10px;
        }

        .row {
            display: flex;
            gap: 50px;
        }

        .detail span {
            display: inline-block;
            border: 1px solid;
            border-radius: 10px;
            padding: 5px 10px;
            margin: 2px;
        }

        .error {
            color: #ff0000
        }
    </style>
</head>

<body>
    <h1><?= htmlspecialchars(_('Test a single VAT'), ENT_QUOTES, 'UTF-8') ?></h1>

    <form method="POST" action="<?= htmlspecialchars(($base_path ?: '') . '/test', ENT_QUOTES, 'UTF-8') ?>">
        <label for="vat"><?= htmlspecialchars(_('VAT number'), ENT_QUOTES, 'UTF-8') ?></label>
        <input type="text" id="vat" name="vat" value="<?= htmlspecialchars($input ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required />
        <button type="submit"><?= htmlspecialchars(_('Validate'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>

    <?php if (($method ?? 'GET') === 'POST'): ?>
        <div class="card">
            <h2><?= htmlspecialchars(_('Result'), ENT_QUOTES, 'UTF-8') ?></h2>

            <div class="row">
                <div><?= htmlspecialchars(_('Status'), ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars((string) ($status ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="row">
                <div><?= htmlspecialchars(_('Input'), ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars((string) ($input ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="row">
                <div><?= htmlspecialchars(_('Final'), ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars((string) ($final ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="row">
                <div><?= htmlspecialchars(_('Corrections'), ENT_QUOTES, 'UTF-8') ?></div>
                <div class="detail">
                    <?php if (!empty($corrections ?? [])): ?>
                        <?php foreach (($corrections ?? []) as $correction): ?>
                            <span><?= htmlspecialchars((string) $correction, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <span><?= htmlspecialchars(_('None'), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($error_msg ?? '')): ?>
                <div class="row">
                    <div><?= htmlspecialchars(_('Error'), ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="error"><?= htmlspecialchars((string) $error_msg, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <p style="margin-top:25px">
        <a
            href="<?= htmlspecialchars(($base_path ?: '') . '/upload', ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(_('Upload CSV'), ENT_QUOTES, 'UTF-8') ?></a>
        ·
        <a
            href="<?= htmlspecialchars(($base_path ?: '') . '/results', ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(_('View results'), ENT_QUOTES, 'UTF-8') ?></a>
    </p>
</body>

</html>