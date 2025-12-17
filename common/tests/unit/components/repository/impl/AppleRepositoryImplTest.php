<?php

namespace common\tests\unit\components\repository\impl;

use common\components\repository\impl\AppleRepositoryImpl;
use common\models\Apple;
use common\models\AppleStatus;
use common\tests\UnitTester;
use yii\db\Exception;
use yii\web\NotFoundHttpException;

class AppleRepositoryImplTest extends \Codeception\Test\Unit
{

    public AppleRepositoryImpl $repository;
    protected UnitTester $tester;

    public function testFindAll()
    {

    }

    /**
     * @throws Exception
     */
    public function testGenerate()
    {
        $repository = new AppleRepositoryImpl();
        $repository->generate(3);

        $db_response=$repository->findAll();
        $this->assertCount(3,$db_response);
        $this->assertNotNull($db_response[0]->color);
        $this->assertNotNull($db_response[0]->status);
        $this->assertEquals(1,$db_response[0]->size);
        $this->assertNotNull($db_response[0]->created_at);
        $this->assertNull($db_response[0]->fallen_at);
        $this->assertEquals(AppleStatus::CREATED->value,$db_response[0]->status);


    }

    public function testGetCount()
    {
        $repository = new AppleRepositoryImpl();
        $repository->generate(6);
        $result=$repository->getCount();


        self::assertEquals(6,$result);
    }


    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function testEatOk(){
        $apple=new Apple();
        $apple->status=AppleStatus::FALLEN->value;
        $apple->save();
        $repository = new AppleRepositoryImpl();
        $repository->eat($apple->id,50);
        $saved=$repository->getById($apple->id);
        $this->assertEquals(0.5,$saved->size);

    }

    public function testEatNotFound(){
        $apple=new Apple();
        $apple->save();
        $repository = new AppleRepositoryImpl();


        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('The requested page does not exist.');
        $repository->eat(3,50);
    }

    public function testEatOver100Percent(){
        $apple=new Apple();
        $apple->status=AppleStatus::FALLEN->value;
        $apple->save();
        $repository = new AppleRepositoryImpl();



        $repository->eat($apple->id,120);
        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('The requested page does not exist.');
        $repository->getById($apple->id);
    }
    public function testEatWithCreatedStatus(){
        $apple=new Apple();
        $apple->save();
        $repository = new AppleRepositoryImpl();



        $repository->eat($apple->id,50);
        $saved=$repository->getById($apple->id);
        $this->assertEquals(1,$saved->size);
    }
}
