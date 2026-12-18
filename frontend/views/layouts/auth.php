<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;

// Authentication pages use the shared document shell without the main sidebar.
$this-> beginContent('@frontend/views/layouts/base.php'); ?>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<!-- Authentication page content is shown without the main navigation sidebar. -->
<main id="main" class="d-flex" role="main">
        <div class="content-wrapper p-3">
            <!-- Display page-level notices before the view content. -->
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
</main>
</div>

<?php $this->endContent() ?>
