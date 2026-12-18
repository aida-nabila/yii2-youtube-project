<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\VideoQueue]].
 *
 * @see \common\models\VideoQueue
 */
class VideoQueueQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \common\models\VideoQueue[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\VideoQueue|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function userIdVideoId($userId, $videoId)
    {
        return $this->andWhere(['user_id' => $userId, 'video_id' => $videoId]);
    }

    public function position($position)
    {
        return $this->andWhere(['position' => $position]);
    }
}
