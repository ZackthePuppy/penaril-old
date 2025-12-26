<?php

namespace app\controllers;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\widgets\ActiveForm;

class PenarilController extends Controller
{

  public function actionIndex()
  {
    return $this->render('index', []);
  }

  public function actionPremium()
  {
      $model = new \app\models\Forms\LeadGenForm();
      $q13Content = [
            'video-desktop' => "https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/ugc-premium.mp4",
            'video-mobile' => "https://dbsbfj4kzy6ko.cloudfront.net/assets/penaril/penaril_premium_last.mp4",
            'list' => [
                [
                    'text' => 'Verifying address',
                    'checked' => false,
                    'duration' => 16000,
                    'stage' => 30,
                ],
                [
                    'text' => 'Address verified',
                    'checked' => true,
                    'duration' => 1000,
                    'stage' => 30,
                ],
                [
                    'text' => 'Checking For existing Order',
                    'checked' => false,
                    'duration' => 16000,
                    'stage' => 60,
                ],
                [
                    'text' => 'No existing orders confirmed',
                    'checked' => true,
                    'duration' => 1000,
                    'stage' => 60,
                ],
                [
                    'text' => 'Checking eligibility for FREE 2-day Rushed Shipping',
                    'checked' => false,
                    'duration' => 16000,
                    'stage' => 80,
                ],
                [
                    'text' => 'Eligible for FREE 2-day Rushed Shipping',
                    'checked' => true,
                    'duration' => 1000,
                    'stage' => 80,
                ],
                [
                    'text' => 'Order within the next 10 minutes and claim your Exclusive, LIMITED-TIME OFFER PLUS Free 2-day Rushed Shipping',
                    'checked' => false,
                    'stage' => 100,
                    'duration' => 11000,
                ],
                [
                    'text' => 'Order within the next 10 minutes and claim your Exclusive, LIMITED-TIME OFFER PLUS Free 2-day Rushed Shipping',
                    'checked' => false,
                    'stage' => 100,
                    'duration' => 1000,
                ],
            ]
        ];
      return $this->render('premium', ['q13Content'=> $q13Content,'model' => $model]);
  }

    public function actionOrder()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order', ['model' => $model]);
    }

    public function actionOrder2()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order2', ['model' => $model]);
    }

    public function actionOrder3()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order3', ['model' => $model]);
    }
    public function actionOrder4()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order4', ['model' => $model]);
    }
    public function actionOrder5()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order5', ['model' => $model]);
    }
    public function actionOrder6()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order6', ['model' => $model]);
    }
    public function actionOrder7()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('order7', ['model' => $model]);
    }

    public function actionUpsell1m()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('upsell1m', ['model' => $model]);
    }


    public function actionUpsell3m()
    {
        $model = new \app\models\Forms\OrderForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }

        $model->setAttributes($_SESSION['lead-gen']??null);

        return $this->render('upsell3m', ['model' => $model]);
    }

    public function actionUpsell() {

        $model = new \app\models\Forms\UpsellForm();


        // validate any AJAX requests fired off by the form
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            return ActiveForm::validate($model);
        }


        return $this->render('upsell',
            ['model' => $model]);
    }

    public function actionThankyou() {
        return $this->render('thankyou');
    }
}
