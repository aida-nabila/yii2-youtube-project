<?php

namespace frontend\controllers;

use common\models\VideoLike;
use common\models\VideoBookmark;
use common\models\VideoComments;
use common\models\VideoQueue;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\data\ActiveDataProvider;
use common\models\Video;
use common\models\VideoView;
use yii\helpers\Url;
use yii\web\Response;

/**
 * Handles video listing, viewing, watch status, and like/dislike actions.
 */
class VideoController extends Controller
{
    /**
     * Configures access and HTTP verb rules for video actions.
     *
     * @return array
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['like', 'dislike', 'history', 'toggle-bookmark', 'watch-later', 'remove-bookmark', 'clear-queue', 'lliked', 'comment'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@']
                    ]
                ]
            ],
            'verb' => [
                'class'=> VerbFilter::className(),
                'actions' => [
                    'like' => ['post'],
                    'dislike'=> ['post'],
                    'toggle-bookmark' => ['post'],
                    'remove-bookmark' => ['post'],
                    'clear-queue' => ['post'],
                    'comment' => ['post'],
                ]
            ]
        ];
    }

    /**
     * Displays the list of published videos.
     *
    * @return string|\yii\web\Response
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            "query"=> Video::find()->with('createdBy')->published()->latest()
        ]);
        return $this->render("index", ["dataProvider" => $dataProvider]);
    }

    /**
     * Displays a video and records or updates the user's view.
     *
     * @param string $id Video identifier
    * @return string|\yii\web\Response
     * @throws NotFoundHttpException when the video does not exist
     */
    public function actionView($id)
    {
        $this->layout = "auth";
        $video = Video::findOne($id);
        if(!$video){
            throw new NotFoundHttpException("Video does not exist");
        }

        $userId = \Yii::$app->user->id;
        $videoView = $this->videoView($id, $userId);
        $videoView->created_at = time();

        if (!$videoView->save()) {
            throw new ServerErrorHttpException('Failed to record video view.');
        }

        $similarVideos = Video::find()
        ->published()
        ->andWhere(['NOT', ['video_id' => $id]])
        ->byKeyword($video->title)
        ->limit(11)
        ->all();

        $query = Video::find()
        ->alias('v')
        ->innerJoin(['vq' => VideoQueue::tableName()], '[[vq.video_id]] = [[v.video_id]]')
        ->where(['vq.user_id' => $userId])
        ->orderBy(['vq.created_at' => SORT_ASC, 'vq.id' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $commentsProvider = new ActiveDataProvider([
            'query' => VideoComments::find()
                ->with('user')
                ->where(['video_id' => $video->video_id])
                ->orderBy(['created_at' => SORT_DESC]),
        ]);

        return $this->render('view', [
            'model' => $video,
            'similarVideos' => $similarVideos,
            'queueDataProvider' => $dataProvider,
            'commentsProvider' => $commentsProvider,
        ]);
    }

    /**
     * Adds or removes a like, or replaces a dislike with a like.
     *
     * @param string $id Video identifier
    * @return string|\yii\web\Response
     * @throws NotFoundHttpException when the video does not exist
     */
    public function actionLike($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;

        $videoLikeDislike = VideoLike::find()->userIdVideoId($userId, $id)->one();

        if(!$videoLikeDislike){
            $this->saveLikeDislike($id, $userId, VideoLike::TYPE_LIKE);
        } else if ($videoLikeDislike->type == VideoLike::TYPE_LIKE){
            $videoLikeDislike->delete();
        } else {
            $videoLikeDislike->delete();
            $this->saveLikeDislike($id, $userId, VideoLike::TYPE_LIKE);
        }
        
        $response = \Yii::$app->response;
        $response->content = $this->renderAjax('_buttons', ['model' => $video]);
        return $response;
    }

    /**
     * Adds or removes a dislike, or replaces a like with a dislike.
     *
     * @param string $id Video identifier
     * @return string
     * @throws NotFoundHttpException when the video does not exist
     */
    public function actionDislike($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;

        $videoLikeDislike = VideoLike::find()->userIdVideoId($userId, $id)->one();

        if(!$videoLikeDislike){
            $this->saveLikeDislike($id, $userId, VideoLike::TYPE_DISLIKE);
        } else if ($videoLikeDislike->type == VideoLike::TYPE_DISLIKE){
            $videoLikeDislike->delete();
        } else {
            $videoLikeDislike->delete();
            $this->saveLikeDislike($id, $userId, VideoLike::TYPE_DISLIKE);
        }
        
        return $this->renderAjax('_buttons', ['model' => $video]);
    }

    protected function videoView($videoId, $userId)
    {
        $videoView = $userId === null
            ? null
            : VideoView::find()
                ->userIdVideoId($userId, $videoId)
                ->latest()
                ->one();

        if ($videoView !== null) {
            return $videoView;
        }

        $videoView = new VideoView();
        $videoView->video_id = $videoId;
        $videoView->user_id = $userId;
        $videoView->created_at = time();

        return $videoView;
    }

    public function actionSearch($keyword)
    {
        $query = Video::find()->published()->latest();

        if($keyword)
        {
            $query->byKeyword($keyword);
        }
        $dataProvider = new ActiveDataProvider([
            "query"=> $query
        ]);
        return $this->render("search", ["dataProvider" => $dataProvider]);
    }

    public function actionHistory()
    {
        $query = Video::find()
        ->alias('v')
        ->innerJoin("(SELECT video_id, MAX(created_at) as max_date FROM video_view WHERE user_id = :userId GROUP BY video_id) vv", 'vv.video_id = v.video_id', 
        ['userId' => \Yii::$app->user->id])
        ->orderBy("vv.max_date DESC");

        $dataProvider = new ActiveDataProvider([
            "query"=> $query
        ]);
        return $this->render("history", ["dataProvider" => $dataProvider]);
    }

    /**
     * Retrieve the current user's bookmarked videos, ordered by the latest bookmark date.
     * Also retrieve the latest bookmarked video to display as the featured video.
     *
     * @return string
     */
    public function actionWatchLater()
    {
        $userId = \Yii::$app->user->id;
        $latestBookmark = VideoBookmark::find()
            ->where(['user_id' => $userId])
            ->latest()
            ->with('video')
            ->one();

        $query = Video::find()
            ->alias('v')
            ->innerJoin(['vb' => VideoBookmark::tableName()], '[[vb.video_id]] = [[v.video_id]]')
            ->where(['vb.user_id' => $userId])
            ->orderBy(['vb.created_at' => SORT_ASC, 'vb.id' => SORT_ASC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('bookmark', [
            'dataProvider' => $dataProvider,
            'latestVideo' => $latestBookmark ? $latestBookmark->video : null,
        ]);
    }

    public function actionLiked()
    {
        $userId = \Yii::$app->user->id;
        $latestLikedVideo = VideoLike::find()
            ->where(['user_id' => $userId, 'type' => VideoLike::TYPE_LIKE])
            ->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])
            ->with('video')
            ->one();

        $query = Video::find()
            ->alias('v')
            ->innerJoin(['vl' => VideoLike::tableName()], '[[vl.video_id]] = [[v.video_id]]')
            ->where(['vl.user_id' => $userId, 'vl.type' => VideoLike::TYPE_LIKE])
            ->orderBy(['vl.created_at' => SORT_DESC, 'vl.id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('liked', [
            'dataProvider' => $dataProvider,
            'latestVideo' => $latestLikedVideo ? $latestLikedVideo->video : null,
        ]);
    }

    private function ajaxOptionsResponse($video, $message)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $userId = Yii::$app->user->id;

        return [
            'success' => true,
            'message' => $message,
            'isQueued' => $video->isQueuedBy($userId),
            'isBookmarked' => $video->isBookmarkedBy($userId),
        ];
    }

    /**
     * Toggle a video bookmark for the current user.
     * If the bookmark already exists, remove it. Otherwise, create a new bookmark.
     *
     * @param int $id Video ID
     * @return mixed
     */

    public function actionToggleBookmark($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;
        $bookmark = VideoBookmark::find()->userIdVideoId($userId, $id)->one();

        if ($bookmark !== null) {        // there's an existing user_id and video_id combination  
            if ($bookmark->delete() === false) {
                throw new ServerErrorHttpException('Failed to remove video bookmark.');
            }
        } else {
            $bookmark = new VideoBookmark();
            $bookmark->video_id = $id;
            $bookmark->user_id = $userId;
            $bookmark->created_at = time();

            if (!$bookmark->save()) {
                throw new ServerErrorHttpException('Failed to save video bookmark.');
            }
        }

        $returnUrl = \Yii::$app->request->get('returnUrl');
        if (\is_string($returnUrl) && Url::isRelative($returnUrl)) {
            return $this->redirect($returnUrl);
        }

        return $this->renderAjax('_buttons', ['model' => $video]);
    }

    public function actionBookmark($id)
    {
        $video = $this->findVideo($id);
        $userId = Yii::$app->user->id;

        $bookmark = VideoBookmark::find()->userIdVideoId($userId, $id)->one();

        if ($bookmark !== null) {
            if ($bookmark->delete() === false) {
                throw new ServerErrorHttpException('Failed to remove video bookmark.');
            }
        } else {
            $bookmark = new VideoBookmark();
            $bookmark->video_id = $id;
            $bookmark->user_id = $userId;
            $bookmark->created_at = time();

            if (!$bookmark->save()) {
                throw new ServerErrorHttpException('Failed to save video bookmark.');
            }
        }

        return $this->ajaxOptionsResponse($video, 'Bookmark updated.');
}

    /**
     * Remove a video from the current user's bookmarks.
     *
     * @param int $id Video ID
     * @return mixed
     */
    public function actionRemoveBookmark($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;
        $bookmark = VideoBookmark::find()->userIdVideoId($userId, $id)->one();

        if ($bookmark !== null && $bookmark->delete() === false) {
            throw new ServerErrorHttpException('Failed to remove video bookmark.');
        }

        return $this->ajaxOptionsResponse($video, 'Video added to Watch Later.');
    }

    public function actionQueue($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;
        $queue = VideoQueue::find()->userIdVideoId($userId, $id)->one();
        if ($queue === null) {
            $lastPosition = VideoQueue::find()->where(['user_id' => $userId])->max('position');

            $queue = new VideoQueue();
            $queue->video_id = $id;
            $queue->user_id = $userId;
            $queue->position = ($lastPosition ?? 0) + 1;
            $queue->created_at = time();

            if (!$queue->save()) {
                throw new ServerErrorHttpException('Failed to add video to queue.');
            }
        }

        return $this->ajaxOptionsResponse($video, 'Video added to queue.');
    }

    public function actionRemoveQueue($id)
    {
        $video = $this->findVideo($id);
        $userId = \Yii::$app->user->id;
        $queue = VideoQueue::find()->userIdVideoId($userId, $id)->one();

        if ($queue !== null && $queue->delete() === false) {
            throw new ServerErrorHttpException('Failed to remove video from queue.');
        }

        return $this->ajaxOptionsResponse($video, 'Video removed from queue.');
    }

    public function actionClearQueue()
    {
        $userId = \Yii::$app->user->id;
        VideoQueue::deleteAll(['user_id' => $userId]);

        // return a JSON response to the AJAX request
        \Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'success' => true,
            'message' => 'Queue cleared successfully',
        ];
    }

    public function actionNextVideo($id)
    {
        $userId = \Yii::$app->user->id;
        \Yii::$app->response->format = Response::FORMAT_JSON;

        // Find the current video in the user's queue
        $queue = VideoQueue::find()->userIdVideoId($userId, $id)->one();

        $query = VideoQueue::find()->where(['user_id' => $userId]);
        if ($queue !== null) {
            $query->andWhere(['>', 'position', $queue->position]);
        }

        $nextVideo = $query
            ->orderBy(['position' => SORT_ASC, 'id' => SORT_ASC])
            ->one();

        // Return the next video's URL
        return [
            'url' => $nextVideo !== null
            ? Url::to(['/video/view', 'id' => $nextVideo->video_id])
            : null,
        ];
    }

    public function actionComment($id)
    {
        $video = $this->findVideo($id);

        $comment = new VideoComments();
        $comment->video_id = $video->video_id;
        $comment->user_id = Yii::$app->user->id;
        $comment->comment = Yii::$app->request->post('comment', '');
        $comment->created_at = time();

        if (!$comment->save()) {
            $errors = $comment->getFirstErrors();
            if ($errors === []) {
                throw new ServerErrorHttpException('Failed to save video comment.');
            }
        } 

        return $this->redirect(['view', 'id' => $video->video_id]);
    }

    public function actionDisplayComment($id)
    {

        $query = VideoComments::find()->where(['video_id' => $id])->orderBy(['created_at'=> SORT_DESC]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('view', ['dataProvider' => $dataProvider]);
    }

    /**
     * Finds a video by its identifier.
     *
     * @param string $id Video identifier
     * @return Video
     * @throws NotFoundHttpException when the video does not exist
     */
    protected function findVideo($id)
    {
        $video = Video::findOne($id);
        if(!$video){
            throw new NotFoundHttpException('Video does not exist');
        }
        return $video;
    }

    /**
     * Creates a like or dislike record for a video and user.
     *
     * @param string $videoId Video identifier
     * @param int $userId User identifier
     * @param int $type Like or dislike type
     * @return void
     */
    protected function saveLikeDislike($videoId, $userId, $type)
    {
            $videoLikeDislike = new VideoLike();
            $videoLikeDislike->video_id = $videoId;
            $videoLikeDislike->user_id = $userId;
            $videoLikeDislike->type = $type;
            $videoLikeDislike->created_at = time();
            $videoLikeDislike->save();
    }

}

?>