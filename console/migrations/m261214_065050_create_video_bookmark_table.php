<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%video_bookmark}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%video}}`
 * - `{{%user}}`
 */
class m261214_065050_create_video_bookmark_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%video_bookmark}}', [
            'id' => $this->primaryKey(),
            'video_id' => $this->string(16)->notNull(),
            'user_id' => $this->integer(11)->notNull(),
            'created_at' => $this->integer(11)->notNull(),
        ]);

        // creates index for column `video_id`
        $this->createIndex(
            'idx-video_bookmark-user_id-video_id',
            '{{%video_bookmark}}',
            ['user_id', 'video_id'],   // the combination of user_id and video_id must be unique
            true                       // the combination cannot be duplicated
        );

        // add foreign key for table `{{%video}}`
        $this->addForeignKey(
            '{{%fk-video_bookmark-video_id}}',
            '{{%video_bookmark}}',
            'video_id',
            '{{%video}}',
            'video_id',
            'CASCADE'
        );

        // creates index for column `user_id`
        $this->createIndex(
            '{{%idx-video_bookmark-user_id}}',
            '{{%video_bookmark}}',
            'user_id'
        );

        // add foreign key for table `{{%user}}`
        $this->addForeignKey(
            '{{%fk-video_bookmark-user_id}}',
            '{{%video_bookmark}}',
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
            '{{%fk-video_bookmark-video_id}}',
            '{{%video_bookmark}}'
        );

        // drops index for column `video_id`
        $this->dropIndex(
            '{{%idx-video_bookmark-video_id}}',
            '{{%video_bookmark}}'
        );

        // drops foreign key for table `{{%user}}`
        $this->dropForeignKey(
            '{{%fk-video_bookmark-user_id}}',
            '{{%video_bookmark}}'
        );

        // drops index for column `user_id`
        $this->dropIndex(
            '{{%idx-video_bookmark-user_id}}',
            '{{%video_bookmark}}'
        );

        $this->dropTable('{{%video_bookmark}}');
    }
}
