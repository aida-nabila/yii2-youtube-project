<?php

use yii\db\Migration;

class m261214_111500_add_type_to_video_view_table extends Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%video_view}}', 'type', $this->integer(1));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%video_view}}', 'type');
    }
}
