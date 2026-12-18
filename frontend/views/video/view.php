<?php
/** @var $model \common\models\Video */
/** @var $similarVideos \common\models\Video[] */

use \yii\widgets\Pjax;
use \yii\widgets\ListView;
use \yii\widgets\ActiveForm;
use \yii\helpers\Html;
use \yii\helpers\Url;
?>

<div class="row video-view-layout">
    <div class="col-sm-9">
        <div class="embed-responsive embed-responsive-16by9">
            <video id="videoPlayer"
                   class="embed-responsive-item"
                   poster="<?php echo $model->getThumbnailLink() ?>"
                   src="<?= $model->getVideoLink() ?>"
                   data-next-url="<?= Html::encode(Url::to(['video/next-video', 'id' => $model->video_id])) ?>"
                   controls></video>
        </div>
        <h6 class="mt-2"><?php echo $model->title ?></h6>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <?php echo $model->getViews()->count() ?> views • <?php echo Yii::$app->formatter->asDate($model->created_at) ?>
            </div>
            <div>
                <?php Pjax::begin() ?>
                <?php echo $this->render('_buttons', [ 
                    'model'=> $model,
                ]) ?>
                <?php Pjax::end() ?>
            </div>
        </div>
        <div>
            <p>
                <?php echo \common\helpers\Html::channelLink($model->createdBy) ?>
            </p>

            <?php echo Html::encode($model->description) ?>
        </div>
        <!-- Comments -->
        <div class="mt-5">
            <h5>Comments</h5>

            <div class="comment-form">
                <?php $form = ActiveForm::begin([
                    'action' => ['video/comment', 'id' => $model->video_id],
                    'method' => 'post',
                    'options' => ['class' => 'comment-form']
                ]); ?>

                <div class="form-group">
                    <textarea
                        class="form-control"
                        name="comment"
                        rows="1"
                        placeholder="Add a comment..."
                        required
                    ></textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary mt-2">
                        Comment
                    </button>
                </div>

                <?php ActiveForm::end(); ?>

                <!-- Display Comments -->
                <?= ListView::widget([
                    'dataProvider' => $commentsProvider,
                    'summary' => false,
                    'itemView' => function ($model) {
                        $username = $model->user ? $model->user->username : 'Unknown user';

                        return Html::tag('div',
                            // Username and time
                            Html::tag('div',
                                Html::tag('strong', Html::encode($username)) .
                                Html::tag('small',
                                    Yii::$app->formatter->asRelativeTime($model->created_at),
                                    ['class' => 'text-muted ms-2']
                                ),
                                ['class' => 'd-flex align-items-center mb-1']
                            ) .

                            // Comment text
                            Html::tag('p', Html::encode($model->comment), [
                                'class' => 'mb-0'
                            ]),
                            ['class' => 'comment-item py-3']
                        );
                    },
                    'emptyText' => 'No comments yet.',
                    'itemOptions' => [
                        'tag' => false,
                    ],
                ]) ?>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <!-- Queue -->
        <?php if ($queueDataProvider->getTotalCount() > 0) : ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5>Queue</h5>
                        <a href="<?php echo Url::to(['video/clear-queue']) ?>" class="text-muted clear-queue">
                            Clear
                        </a>
                    </div>
                    <!-- Display queued videos -->
                    <?php echo ListView::widget([
                        'dataProvider' => $queueDataProvider,
                        'itemView' => '_queue_item',
                        'layout' => '{items}',
                        'itemOptions' => [
                            'tag' => false,
                        ]
                    ]) ?>
                </div>
            </div>
        <?php endif ?>

        <!-- Similar videos -->
        <?php foreach ($similarVideos as $similarVideo): ?>
            <div class="mb-3">
                <a class="d-block mb-2" href="<?php echo Url::to(['/video/view', 'id' => $similarVideo->video_id]) ?>">
                    <div class="ratio ratio-16x9 similar-video-preview-container">
                        <video class="similar-video-preview" poster="<?php echo $similarVideo->getThumbnailLink() ?>" src="<?= $similarVideo->getVideoLink() ?>"></video>
                    </div>
                </a>
                <div>
                    <h6 class="mt-0"><?php echo $similarVideo->title ?></h6>
                    <div class="text-muted">
                        <p class="m-0">
                            <?php echo \common\helpers\Html::channelLink($similarVideo->createdBy) ?>
                        </p>
                        <small>
                            <?php echo $similarVideo->getViews()->count() ?> views •
                            <?php echo Yii::$app->formatter->asRelativeTime($similarVideo->created_at) ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>