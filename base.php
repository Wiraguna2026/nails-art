<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Orbit Nails') ?> · orbit nails.</title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orbit.css') ?>">
</head>
<body class="<?= esc($bodyClass ?? '', 'attr') ?>">
<?= $this->renderSection('body') ?>
<script src="<?= base_url('assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/orbit.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
