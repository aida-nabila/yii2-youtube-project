<?php
/** @var \common\models\User */

use yii\helpers\Url;
?>

<a class="btn <?php echo $channel->isSubscribed(Yii::$app->user->id) ? 'btn-secondary' : 'btn-danger' ?>"
    href="<?php echo Url::to(['channel/subscribe', 'username' => $channel->username]) ?>"
    role="button" data-method="post" data-pjax="1">Subscribe <i class="fa-regular fa-bell"></i></a>
    <?php echo $channel->getSubscribers()->count() ?>
