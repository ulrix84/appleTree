<?php

namespace common\tests\unit\components\repository\impl;

use common\components\repository\impl\AppleRepositoryImpl;
use common\models\Apple;
use common\models\AppleColor;
use common\models\AppleStatus;
use common\tests\UnitTester;
use PHPUnit\Framework\TestCase;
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
        $apples=$repository->generate(3);
        $this->assertCount(3,$apples);
        $this->assertEquals(1,$apples[0]->size);
        $this->assertNotNull($apples[0]->color);
        $this->assertNotNull($apples[0]->status);
        $this->assertNotNull($apples[0]->created_at);
        $this->assertNull($apples[0]->fallen_at);
        $this->assertEquals(AppleStatus::CREATED->value,$apples[0]->status);
        //db_request;
        $db_response=$repository->findAll();
        $this->assertCount(3,$db_response);
        $this->assertNotNull($db_response[0]->color);
        $this->assertNotNull($db_response[0]->status);
        $this->assertEquals(1,$db_response[0]->size);
        $this->assertNotNull($apples[0]->created_at);
        $this->assertNull($apples[0]->fallen_at);
        $this->assertEquals(AppleStatus::CREATED->value,$db_response[0]->status);


    }

    public function testGetCount()
    {
        $repository = new AppleRepositoryImpl();
        $repository->generate(6);
        $result=$repository->getCount();


        self::assertEquals(6,$result);
    }

    public function testSave()
    {
        $apple=new Apple();
        $apple->color='red';
        $repository = new AppleRepositoryImpl();
        $repository->save($apple);

        $this->tester->seeRecord(Apple::class,['id'=>1,'size'=>1,'color'=>'red','status'=>'created']);
    }

    public function testEatOk(){
        $apple=new Apple();
        $repository = new AppleRepositoryImpl();
        $result=$repository->save($apple);
        $repository->eat($result->id,50);
        $saved=$repository->getById($result->id);
        $this->assertEquals(0.5,$saved->size);

    }

    public function testEatNotFound(){
        $apple=new Apple();
        $repository = new AppleRepositoryImpl();
        $repository->save($apple);

        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('The requested page does not exist.');
        $repository->eat(3,50);
    }

    public function testEatOver100Percent(){
        $apple=new Apple();
        $apple->status=AppleStatus::FALLEN->value;
        $repository = new AppleRepositoryImpl();
        $result=$repository->save($apple);


        $repository->eat($result->id,120);
        $this->expectException(NotFoundHttpException::class);
        $this->expectExceptionMessage('The requested page does not exist.');
        $repository->getById($result->id);
    }
    public function testEatWithCreatedStatus(){
        $apple=new Apple();
        $repository = new AppleRepositoryImpl();
        $result=$repository->save($apple);


        $repository->eat($result->id,50);
        $saved=$repository->getById($result->id);
        $this->assertEquals(1,$saved->size);
    }
}
