<?php

use yii\helpers\StringHelper;
use yii\helpers\Url;
/**
 * @var $model \common\models\Video
 */

?>


<div class="media">
    <a href="<?php echo Url::to(['/video/update', 'video_id' => $model->video_id]) ?>">
        <div class="embed-responsive embed-responsive-16by9 mr-2" style="width: 120px">
            <video class="video-preview" poster="<?php echo $model->getThumbnailLink() ?>" src="<?= $model->getVideoLink() ?>"></video>
        </div>
    </a>
    <div class="media-body">
        <h6><?php echo $model->title ?></h6>
        <?php echo StringHelper::truncate($model->description, 10) ?>
    </div>
</div>
