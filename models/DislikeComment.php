<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "dislike_comment".
 *
 * @property int $id
 * @property int $id_user
 * @property int $id_comment
 */
class DislikeComment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dislike_comment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_user', 'id_comment'], 'required'],
            [['id_user', 'id_comment'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_user' => 'Id User',
            'id_comment' => 'Id Comment',
        ];
    }
}
