<?php

namespace app\modules\supps\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;

class OrderController extends Controller
{

    public function actionIndex()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('index', ['model' => $model]);
    }

}