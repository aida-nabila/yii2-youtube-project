<?php

use yii\db\Migration;

class m261213_073236_create_fulltext_index_on_video extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->execute("ALTER TABLE {{%video}} ADD FULLTEXT(title, description, tags)");
    
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261213_073236_create_fulltext_index_oon_video cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261213_073236_create_fulltext_index_oon_video cannot be reverted.\n";

        return false;
    }
    */
}
