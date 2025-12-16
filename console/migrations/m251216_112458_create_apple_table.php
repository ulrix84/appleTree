<?php

use common\models\AppleStatus;
use yii\db\Migration;

/**
 * Handles the creation of table `{{%apple}}`.
 */
class m251216_112458_create_apple_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%apple}}', [
            'id' => $this->primaryKey(),
            'color' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
            'fallen_at' => $this->dateTime(),
            'status' => $this->string()->notNull()->defaultValue(AppleStatus::CREATED->value),
            'size' => $this->float()->notNull(),

        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%apple}}');
    }
}
