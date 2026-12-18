<?php
/** @var $model \common\models\Video */

use \yii\helpers\Url;
use \common\helpers\Html;
?>

<div class="row align-items-start py-2 mt-3 bookmark-item" data-video-id="<?= $model->video_id ?>">
    <div class="col-sm-3">
        <div class="card">
            <a href="<?php echo Url::to(['/video/view', 'id' => $model->video_id]) ?>">
                <div class="embed-responsive embed-responsive-16by9">
                    <video class="video-preview" poster="<?php echo $model->getThumbnailLink() ?>" src="<?= $model->getVideoLink() ?>"></video>
                </div>
            </a>
        </div>
    </div>

    <div class="col-sm-9 mt-1">
        <div>
            <h5><?php echo $model->title ?></h5>
            <div class="d-flex justify-content-between">
                <p class="text-muted">
                    <?php echo Html::channelLink($model->createdBy) ?> •
                    <?php echo $model->getViews()->count() ?> views •
                    <?php echo Yii::$app->formatter->asRelativeTime($model->created_at) ?>
                </p>
                <div class="dropdown">
                    <button class="btn btn-light" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>

                    <div class="dropdown-menu dropdown-menu-end">
                        <?php echo $this->render('_options', [ 
                            'model'=> $model,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
