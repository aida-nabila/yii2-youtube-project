<?php

namespace common\models\query;

/**
 * This is the ActiveQuery class for [[\common\models\VideoBookmark]].
 *
 * @see \common\models\VideoBookmark
 */
class VideoBookmarkQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \common\models\VideoBookmark[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\VideoBookmark|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    public function userIdVideoId($userId, $videoId)
    {
        return $this->andWhere(['user_id' => $userId, 'video_id' => $videoId]);
    }

    public function latest()
    {
        return $this->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC]);
    }
}
