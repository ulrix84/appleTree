<?php
declare(strict_types=1);
namespace backend\controllers;


use common\components\repository\AppleRepository;
use common\components\repository\impl\AppleRepositoryImpl;

use common\models\Apple;
use common\models\LoginForm;
use Random\RandomException;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Exception;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\VarDumper;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
class AppleController extends Controller
{
    /**
     * {@inheritdoc}
     */

    private $appleRepository;
    // Inject the repository via the constructor
    public function __construct($id, $module, AppleRepository $appleRepository, $config = [])
    {
        $this->appleRepository = $appleRepository;
        parent::__construct($id, $module, $config);
    }
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error','generate','fall','eat'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'eat' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $provider = new ActiveDataProvider([
            'query' => $this->appleRepository->getProviderQuery(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,

                ]
            ],
        ]);
        return $this->render('index',['dataProvider' => $provider]);

    }

    /**
     * @throws Exception
     */
    public function actionGenerate(): Response
    {
        try {
            $this->appleRepository->generate(random_int(3,20));

        }catch (RandomException $e){
            VarDumper::dump($e,10,true);
            die();
        }

        return $this->redirect('index');

    }

    public function actionFall(int $id): string
    {
        $this->appleRepository->fall($id);
        $provider = new ActiveDataProvider([
            'query' => $this->appleRepository->getProviderQuery(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,

                ]
            ],
        ]);
        if (Yii::$app->request->isAjax) {
            return $this->renderAjax('index',['dataProvider' => $provider]);
        }

        return $this->render('index',['dataProvider' => $provider]);

    }
    public function actionEat(int $id): string
    {
       $this->appleRepository->eat($id,(int)Yii::$app->request->post('percent'));
       $provider = new ActiveDataProvider([
            'query' => $this->appleRepository->getProviderQuery(),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_ASC,

                ]
            ],
        ]);
        if (Yii::$app->request->isAjax) {

            return $this->renderAjax('index',['dataProvider' => $provider]);

        }

        return $this->render('index',['dataProvider' => $provider]);
    }


}
