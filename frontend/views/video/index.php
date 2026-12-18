<?php
/** @var $dataProvider \yii\data\ActiveDataProvider */

use yii\widgets\ListView;
?>

<?php echo ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_video_item',
    'layout' => '<div class="video-list d-flex flex-wrap justify-content-start">{items}</div>{pager}',
    'itemOptions' => [
        'tag' => false,
    ]
]) ?>