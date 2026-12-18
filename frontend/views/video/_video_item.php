<?php
/** @var $model \common\models\Video */

use \yii\helpers\Url
?>

<div class="card m-3 border-0" style=" width: 20rem;">
    <a href="<?php echo Url::to(['/video/view', 'id' => $model->video_id]) ?>">
        <div class="embed-responsive embed-responsive-16by9">
            <video class="video-preview" poster="<?php echo $model->getThumbnailLink() ?>" src="<?= $model->getVideoLink() ?>"></video>
        </div>
    </a>

    <div class="card-body p-2">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h6 class="card-title m-0">
                    <?php echo $model->title ?>
                </h6>

                <p class="text-muted card-text m-0">
                    <?php echo \common\helpers\Html::channelLink($model->createdBy) ?>
                </p>

                <p class="card-text m-0">
                    <?php echo $model->getViews()->count() ?> views •
                    <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
                </p>
            </div>

            <div class="dropdown">
                <button class="btn btn-light btn-sm" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-ellipsis-vertical"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-end">
                    <?php echo $this->render('_options', [
                        'model' => $model,
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>