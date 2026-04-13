<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "like_comment".
 *
 * @property int $id
 * @property int $id_comment
 * @property int $id_user
 */
class LikeComment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'like_comment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_comment', 'id_user'], 'safe'],
            // [['id_comment', 'id_user'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_comment' => 'Id Comment',
            'id_user' => 'Id User',
        ];
    }
}
