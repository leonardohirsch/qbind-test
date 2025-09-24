<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($title ?? 'Results', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .wrapper {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            flex-wrap: wrap
        }

        .card {
            border: 1px solid;
            padding: 10px;
            flex: 1;
        }

        table {
            width: 100%;
        }

        th,
        td {
            border: 1px solid;
            padding: 5px 10px;
            text-align: left;
            vertical-align: top
        }

        .detail span {
            display: inline-block;
            border: 1px solid;
            border-radius: 10px;
            padding: 5px 10px;
            margin: 2px;
        }

        .links a {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <h1><?= htmlspecialchars(_('Results'), ENT_QUOTES, 'UTF-8') ?></h1>

    <div class="wrapper">
        <div class="card">
            <h2><?= htmlspecialchars(_('Valid VAT numbers'), ENT_QUOTES, 'UTF-8') ?></h2>
            <?php renderTable(items: $valid ?? []); ?>
        </div>

        <div class="card">
            <h2><?= htmlspecialchars(_('Corrected VAT numbers'), ENT_QUOTES, 'UTF-8') ?></h2>
            <?php renderTable(items: $corrected ?? [], showFinal: true, showCorrections: true); ?>
        </div>

        <div class="card">
            <h2><?= htmlspecialchars(_('Incorrect VAT numbers'), ENT_QUOTES, 'UTF-8') ?></h2>
            <?php renderTable(items: $invalid ?? [], showError: true); ?>
        </div>
    </div>

    <p class="links" style="margin-top:16px">
        <a href="./upload"><?= htmlspecialchars(_('Upload another file'), ENT_QUOTES, 'UTF-8') ?></a>
        <a href="./results"><?= htmlspecialchars(_('Refresh'), ENT_QUOTES, 'UTF-8') ?></a>
    </p>
</body>

</html>

<?php
/**
 * @param array<int,array<string,mixed>> $items
 * @param bool $showFinal
 * @param bool $showCorrections
 * @param bool $showError
 */
function renderTable(
    array $items,
    bool $showFinal = false,
    bool $showCorrections = false,
    bool $showError = false
): void {
    if (empty($items)) {
        echo '<p>' . htmlspecialchars(_('No data'), ENT_QUOTES, 'UTF-8') . '</p>';
        return;
    }

    echo '<table><thead><tr>';
    echo '<th>' . htmlspecialchars(_('Input'), ENT_QUOTES, 'UTF-8') . '</th>';

    if ($showFinal) {
        echo '<th>' . htmlspecialchars(_('Final'), ENT_QUOTES, 'UTF-8') . '</th>';
    }
    if ($showCorrections) {
        echo '<th>' . htmlspecialchars(_('Corrections'), ENT_QUOTES, 'UTF-8') . '</th>';
    }
    if ($showError) {
        echo '<th>' . htmlspecialchars(_('Error'), ENT_QUOTES, 'UTF-8') . '</th>';
    }

    echo '<th>' . htmlspecialchars(_('Created at'), ENT_QUOTES, 'UTF-8') . '</th>';
    echo '</tr></thead><tbody>';

    foreach ($items as $item) {
        echo '<tr>';

        echo '<td>' . htmlspecialchars((string) ($item['input'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';

        if ($showFinal) {
            echo '<td>' . htmlspecialchars((string) ($item['final'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
        }

        if ($showCorrections) {
            echo '<td class="detail">';
            $corrections = $item['corrections'] ?? [];
            if (!empty($corrections) && is_array($corrections)) {
                foreach ($corrections as $label) {
                    echo '<span>' . htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') . '</span>';
                }
            } else {
                echo '<span class="muted">' . htmlspecialchars(_('None'), ENT_QUOTES, 'UTF-8') . '</span>';
            }
            echo '</td>';
        }

        if ($showError) {
            echo '<td>' . htmlspecialchars((string) ($item['error'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
        }

        echo '<td>' . htmlspecialchars((string) ($item['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
        echo '</tr>';
    }

    echo '</tbody></table>';
}