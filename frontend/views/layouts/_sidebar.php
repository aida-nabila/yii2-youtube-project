<?php

?>

<aside class="shadow">
    <?php echo \yii\bootstrap5\Nav::widget([
        'options' => ['class' => 'nav d-flex flex-column nav-pills'],
        'items' => [
            ['label' => 'Home', 'url' => ['/video/index']],
            ['label' => 'History', 'url' => ['/video/history']],
            ['label'=> 'Watch Later','url'=> ['/video/watch-later']],
            ['label'=> 'Liked Videos','url'=>['/video/liked']],
        ],
    ]) ?>
</aside>
