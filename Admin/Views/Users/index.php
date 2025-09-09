<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Users<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>Users</h1>

<table>
    <thead>
        <tr>
            <th>Email</th>
            <th>Username</th>
            <th>Active</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $user): ?>
            <tr>
                <td>
                    <a href="<?= url_to('\Admin\Controllers\Users::show', $user->id) ?>">
                        <?= esc($user->getEmail()) ?>
                    </a>
                </td>
                <td><?= esc($user->username) ?></td>
                <td><?= $user->isActivated() ? 'Yes' : 'No' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $pager->links() ?>

<?= $this->endSection() ?>
