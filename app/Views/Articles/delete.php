<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Delete Article<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>Bye Bye Bye</h1>

<p>Are you sure? 100 precenta sure?</p>

<?= form_open("articles/" . $article->id) ?>

<input type="hidden" name="_method" value="delete">

<button>Yes</button>

</form>

<?= $this->endSection() ?>