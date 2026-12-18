<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%video_view}}`.
 *
 * Foreign keys:
 * - video_id references video.video_id
 * - user_id references user.id
 */
class m261211_055655_create_video_view_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%video_view}}', [
            'id' => $this->primaryKey(),
            'video_id' => $this->string(16)->notNull(),
            'user_id' => $this->integer(11),
            'created_at' => $this->integer(11),
        ]);

        // Index video_id
        $this->createIndex(
            '{{%idx-video_view-video_id}}',
            '{{%video_view}}',
            'video_id'
        );

        // Foreign key: video_view.video_id -> video.video_id
        $this->addForeignKey(
            '{{%fk-video_view-video_id}}',
            '{{%video_view}}',
            'video_id',
            '{{%video}}',
            'video_id',
            'CASCADE'
        );

        // Index user_id
        $this->createIndex(
            '{{%idx-video_view-user_id}}',
            '{{%video_view}}',
            'user_id'
        );

        // Foreign key: video_view.user_id -> user.id
        $this->addForeignKey(
            '{{%fk-video_view-user_id}}',
            '{{%video_view}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey(
            '{{%fk-video_view-user_id}}',
            '{{%video_view}}'
        );

        $this->dropForeignKey(
            '{{%fk-video_view-video_id}}',
            '{{%video_view}}'
        );

        $this->dropTable('{{%video_view}}');
    }
}
