<?php
declare(strict_types=1);
namespace backend\controllers;


use common\components\repository\AppleRepository;
use common\components\repository\impl\AppleRepositoryImpl;

use common\models\Apple;
use common\models\LoginForm;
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
    public function actionIndex()
    {
        $provider = new ActiveDataProvider([
            'query' => Apple::find(),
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
    public function actionGenerate()
    {
        try {
            $appleRepository = new AppleRepositoryImpl();
            $appleRepository->generate(rand(3,20));

        }catch (Exception $e){
            VarDumper::dump($e,10,true);
        }

        return $this->redirect('index');

    }

    public function actionFall($id){
        $this->appleRepository->fall($id);
        return $this->redirect(['index']);
    }
    public function actionEat($id){
        if(Yii::$app->request->isPost){
            $percent = Yii::$app->request->post('percent');
            $this->appleRepository->eat($id,$percent);
            return $this->redirect(['index']);
        }

    }


}
