<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>User<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>User</h1>

<dl>
    <dt>Email</dt>
    <dd><?= esc($user->email) ?></dd>

    <dt>Username</dt>
    <dd><?= esc($user->username) ?></dd>

    <dt>Created</dt>
    <dd>
        <?= $user->created_at instanceof \CodeIgniter\I18n\Time
            ? $user->created_at->toDateTimeString()
            : esc($user->created_at) ?>
    </dd>
</dl>

<?= $this->endSection() ?>
