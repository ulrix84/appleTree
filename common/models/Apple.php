<?php
declare(strict_types=1);
namespace common\models;


use DateTimeZone;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "apple".
 *
 * @property int|null $id
 * @property AppleColor|string|null $color
 * @property AppleStatus|string|null $status
 * @property string|null $created_at
 * @property string|null $fallen_at
 * @property-read string $statusLabel
 * @property float $size
 */

class Apple extends ActiveRecord
{
    /*public ?int $id=null;
    public AppleColor|string|null $color=null;
    public ?string $createdAt=null;
    //public \DateTime $fallenAt;
    public ?string $status=null;
    public ?float $size=null;*/

    public static function tableName(): string
    {
        return 'apple';
    }


    public function rules(): array
    {
        return [
           /* [
                ['color', 'createdAt', 'status'],
                'required',
            ],*/
            ['status', 'in', 'range' => array_column(AppleStatus::cases(),'value')],
            ['status', 'default', 'value' => AppleStatus::CREATED->value],
            ['color', 'in', 'range' => array_column(AppleColor::cases(), 'value')],
            ['color', 'default', 'value' => AppleColor::random()->value],
            ['size', 'default', 'value' => 1.0],
            ['size', 'number', 'max' => 1,'min' => 0],

            [['created_at','fallen_at', 'size','color','status'], 'safe'],

        ];
    }
    public function behaviors(): array
    {


        return [

            'timestamp' => [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new Expression('(SELECT TIMESTAMPADD(SECOND, FLOOR(RAND() * TIMESTAMPDIFF(SECOND, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY))), CURDATE())as created_at)'),
            ],
        ];
    }
    /*public function beforeSave($insert): bool
    {
       if (parent::beforeSave($insert)) {
           if($this->color instanceof AppleColor){
               $this->color=$this->color->value;
           }

           $this->status=AppleStatus::CREATED->value;
           //$this->loadDefaultValues();
           return true;
       }

       return false;

   }*/

    public function getStatusLabel(): string
    {
        return AppleStatus::getLabel($this->status);
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'color' => 'Цвет',
            'size' => 'Целое',
            'status' => 'Статус',
            'created_at'=>'Дата создания',
            'fallen_at'=>'Дата падения',
        ];
    }

    public function canEat():bool
    {
        return $this->status==AppleStatus::FALLEN->value;
    }

    public function fall()
    {
        $this->status = AppleStatus::FALLEN->value;
        $date=new \DateTime("now", new DateTimeZone('UTC'));
        $timezoneName = timezone_name_from_abbr("", 3*3600, 0);
        $date->setTimezone(new DateTimezone($timezoneName));
        $this->fallen_at=$date->format('Y-m-d H:i:s');
        $this->save();
    }

}