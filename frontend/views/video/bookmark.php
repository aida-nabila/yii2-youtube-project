<?php
/** @var $dataProvider \yii\data\ActiveDataProvider */
/** @var $latestVideo \common\models\Video|null */

use yii\widgets\ListView;
use yii\helpers\Url;
use common\helpers\Html;
?>

<div class="row bookmark-page">
    <?php if ($latestVideo !== null): ?>
        <div class="col-sm-4 d-flex mt-3">
            <div class="card p-3 w-100 flex-fill">
                <a href="<?php echo Url::to(['/video/view', 'id' => $latestVideo->video_id]) ?>">
                    <div class="embed-responsive embed-responsive-16by9 mx-auto">
                        <video class="video-preview" poster="<?php echo $latestVideo->getThumbnailLink() ?>" src="<?= $latestVideo->getVideoLink() ?>"></video>
                    </div>
                </a>

                <div class="card-body p-2">
                    <h5>Watch Later</h5>
                    <p class="text-muted card-text m-0">
                        by <?php echo Html::channelLink($latestVideo->createdBy) ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endif ?>

    <div class="<?= $latestVideo !== null ? 'col-sm-8' : 'col-12' ?>">
        <?php echo ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_bookmark_item',
            'layout' => '<div class="d-flex flex-column">{items}</div>{pager}',
            'itemOptions' => [
                'tag' => false,
            ],
        ]) ?>
    </div>
</div>