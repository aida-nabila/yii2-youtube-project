<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Video|null $latestVideo */
/** @var int $numberOfViews */
/** @var int $numberOfSubscribers */
/** @var common\models\Subscriber[] $subscribers */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
?>
<div class="site-index d-flex flex-wrap gap-3 align-items-stretch">
    <div class="card m-2" style="width: 14rem;">
        <?php if ($latestVideo): ?>
        <div class="embed-responsive embed-responsive-16by9">
            <video
                class="video-preview"
                poster="<?= Html::encode($latestVideo->getThumbnailLink()) ?>"
                src="<?= Html::encode($latestVideo->getVideoLink()) ?>"
            ></video>
        </div>
        <div class="card-body">
            <h5 class="card-title"><?= Html::encode($latestVideo->title) ?></h5>
            <p class="card-text">
                Likes: <?= $latestVideo->getLikes()->count() ?><br>
                Views: <?= $latestVideo->getViews()->count() ?>
            </p>
            <a href="<?= Url::to(['/video/update', 'video_id' => $latestVideo->video_id]) ?>" class="btn btn-primary">
                Edit
            </a>
        </div>
        <?php else: ?>
            <div class="card-body">
                You don't have uploaded videos yet
            </div>
        <?php endif; ?>
    </div>

    <div class="card m-2" style="width: 14rem;">
        <div class="card-body">
            <h5 class="card-title">Total Views</h5>
            <p class="card-text fs-1"><?= $numberOfViews ?></p>
        </div>
    </div>

    <div class="card m-2" style="width: 14rem;">
        <div class="card-body">
            <h5 class="card-title">Total Subscribers</h5>
            <p class="card-text fs-1"><?= $numberOfSubscribers ?></p>
        </div>
    </div>

    <div class="card m-2" style="width: 14rem;">
        <div class="card-body">
            <h5 class="card-title">Latest Subscribers</h5>
            <?php foreach ($subscribers as $subscriber): ?>
                <div>
                    <?php echo $subscriber->user->username ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
