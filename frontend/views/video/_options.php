
<?php
use yii\helpers\Url;


// Check whether the current video is already bookmarked or added to the user's queue
$isBookmarked = $model->isBookmarkedBy(Yii::$app->user->id);
$isQueued = $model->isQueuedBy(Yii::$app->user->id);
?>

<!-- Queue -->
<a href="<?= Url::to(['video/' . ($isQueued ? 'remove-queue' : 'queue'), 'id' => $model->video_id]) ?>"
   class="dropdown-item ajax-option"
   data-type="queue"
   data-video-id="<?= $model->video_id ?>">

    <i class="fa-<?= $isQueued ? 'solid' : 'regular' ?> fa-square-plus"></i>
    <?= $isQueued ? 'Remove from queue' : 'Add to queue' ?>
</a>

<!-- Watch Later -->
<a href="<?= Url::to(['video/' . ($isBookmarked ? 'remove-bookmark' : 'bookmark'), 'id' => $model->video_id]) ?>"
   class="dropdown-item ajax-option"
   data-type="bookmark"
   data-video-id="<?= $model->video_id ?>">

    <i class="fa-<?= $isBookmarked ? 'solid' : 'regular' ?> fa-bookmark"></i>
    <?= $isBookmarked ? 'Remove from Watch Later' : 'Add to Watch Later' ?>
</a>
