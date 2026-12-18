<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;

// Render the frontend navigation and page content inside the shared document shell.
$this-> beginContent('@frontend/views/layouts/base.php'); ?>

<main id="main" class="d-flex" role="main">
    <?= $this->render('_sidebar') ?>

        <div class="content-wrapper">
            <!-- Display page-level notices before the view content. -->
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
</main>


<?php $this->endContent() ?>
