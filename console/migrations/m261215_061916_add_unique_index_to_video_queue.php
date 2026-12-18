<?php

use yii\db\Migration;

class m261215_061916_add_unique_index_to_video_queue extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex(
            'idx-video-queue-user_id-video_id',
            '{{%video_queue}}',
            ['user_id','video_id'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex(
            'idx-video_queue-user_id-video_id',
            '{{%video_queue}}'
        );
    }

}
