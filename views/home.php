<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Home', ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    nav.links a {
      display: inline-block;
      margin-right: 15px;
      text-decoration: none;
      padding: 10px 15px;
      border: 1px solid;
      border-radius: 10px;
    }
  </style>
</head>

<body>
  <h1>VAT App</h1>
  <h2>Validate Italian VAT.</h2>

  <nav class="links">
    <a href="<?= htmlspecialchars(($base_path ?? '') . '/upload', ENT_QUOTES, 'UTF-8') ?>">Upload CSV</a>
    <a href="<?= htmlspecialchars(($base_path ?? '') . '/results', ENT_QUOTES, 'UTF-8') ?>">View results</a>
    <a href="<?= htmlspecialchars(($base_path ?? '') . '/test', ENT_QUOTES, 'UTF-8') ?>">Test a single VAT</a>
    </div>
</body>

</html>