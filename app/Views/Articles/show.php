<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Article<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1><?= esc($article->title) ?></h1>

<?php if ($article->image): ?>

    <img src="<?= url_to("Article\Image::get", $article->id) ?>">

    <?= form_open("articles/" . $article->id . "/image/delete") ?>

        <button>Delete</button>

    </form>

<?php else: ?>

    <a href="<?= url_to("Article\Image::new", $article->id) ?>">Edit image</a>

<?php endif; ?>

<p><?= esc($article->content) ?></p>



    <a href="<?= url_to("Articles::edit", $article->id) ?>">Edit</a>




    <a href="<?= url_to("Articles::confirmDelete", $article->id) ?>">Delete</a>



<?= $this->endSection() ?>