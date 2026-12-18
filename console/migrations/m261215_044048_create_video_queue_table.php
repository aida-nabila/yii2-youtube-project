<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%video_queue}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%video}}`
 * - `{{%user}}`
 */
class m261215_044048_create_video_queue_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%video_queue}}', [
            'id' => $this->primaryKey(),
            'video_id' => $this->string(16)->notNull(),
            'user_id' => $this->integer(11)->notNull(),
            'position' => $this->integer(11)->notNull(),
            'created_at' => $this->integer(11)->notNull(),
        ]);

        // creates index for column `video_id`
        $this->createIndex(
            '{{%idx-video_queue-video_id}}',
            '{{%video_queue}}',
            'video_id'
        );

        // add foreign key for table `{{%video}}`
        $this->addForeignKey(
            '{{%fk-video_queue-video_id}}',
            '{{%video_queue}}',
            'video_id',
            '{{%video}}',
            'video_id',
            'CASCADE'
        );

        // creates index for column `user_id`
        $this->createIndex(
            '{{%idx-video_queue-user_id}}',
            '{{%video_queue}}',
            'user_id'
        );

        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-video_queue-user_id}}',
            '{{%video_queue}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%video}}`
        $this->dropForeignKey(
            '{{%fk-video_queue-video_id}}',
            '{{%video_queue}}'
        );

        // drops index for column `video_id`
        $this->dropIndex(
            '{{%idx-video_queue-video_id}}',
            '{{%video_queue}}'
        );

        // drops foreign key for table `{{%user}}`
        $this->dropForeignKey(
            '{{%fk-video_queue-user_id}}',
            '{{%video_queue}}'
        );

        // drops index for column `user_id`
        $this->dropIndex(
            '{{%idx-video_queue-user_id}}',
            '{{%video_queue}}'
        );

        $this->dropTable('{{%video_queue}}');
    }
}
