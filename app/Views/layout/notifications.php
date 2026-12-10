<?php
$notices = [
    ['success', 'status', 'check-circle', session()->getFlashdata('success')],
    ['danger', 'alert', 'exclamation-circle', $errorMessage ?? session()->getFlashdata('error')],
];
?>

<?php foreach ($notices as [$tone, $role, $icon, $message]) : ?>
    <?php if ($message) : ?>
        <div class="alert alert-<?= esc($tone, 'attr') ?> portfolio-notice" role="<?= esc($role, 'attr') ?>">
            <i class="bi bi-<?= esc($icon, 'attr') ?>" aria-hidden="true"></i>
            <span><?= esc((string) $message) ?></span>
            <?php if ($dismissible ?? false) : ?>
                <button type="button" class="notice-dismiss" data-dismiss-notice aria-label="Dismiss notification">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            <?php endif ?>
        </div>
    <?php endif ?>
<?php endforeach ?>
