<?php 
use yii\helpers\Url;
use yii\helpers\Html;

?>

<div class="row mb-3 queue-item">
    <div class="col-sm-5">
        <a href="<?php echo Url::to(['/video/view', 'id' => $model->video_id]) ?>">
            <div class="embed-responsive embed-responsive-16by9">
                <video class="video-preview"
                       poster="<?php echo $model->getThumbnailLink() ?>"
                       src="<?= $model->getVideoLink() ?>">
                </video>
            </div>
        </a>
    </div>
    <div class="col-sm-7">
        <h6>
            <?php echo Html::encode($model->title) ?>
        </h6>

        <small class="text-muted">
            <?php echo \common\helpers\Html::channelLink($model->createdBy) ?>
        </small>
    </div>
</div>