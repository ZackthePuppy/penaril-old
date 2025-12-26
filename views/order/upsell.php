<?php

use app\helpers\UtilityHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
$session = Yii::$app->session;
$next_page = '/order/thankyou';
$payment_method  = 'credit_card';
$auto_rebill_day = '21';
$previous_order  = FALSE;
$product_id = 'nova_boost_1_month';
$product = Yii::$app->params[$product_id];
if (isset($_SESSION['previous_order'])) {
    $previous_order = $_SESSION['previous_order'];

}


?>


<div class="upsell_page">


    <div class="row">
        <?php $form = ActiveForm::begin(['id'                   => 'upsell_form',
                                         'enableAjaxValidation' => TRUE,]); ?>

        <input type="hidden" name="next_page" value="<?= $next_page; ?>">
        <button id="submitBtn" class="">
            Complete My Order!
        </button>
        <div class="">
            <br>
            <?php

            echo $form->field($model, 'previous_order_id')
                      ->hiddenInput(['value' => isset($previous_order['id']) ? $previous_order['id'] : ''])
                      ->label(FALSE);
            echo $form->field($model, 'product_id')->hiddenInput(['value' => $product_id])->label(FALSE);;

            echo $form->field($model, 'terms')
                      ->checkbox(['checked' => TRUE])
                      ->label('Click the checkbox to agree to the <a href="'.  Url::to(['/terms']) .'" class="">Subscription Terms and Conditions.</a>')
            ?>



            <p class="subscription-part pb-3">Subscription Terms and
                Conditions: For your convenience and to maximize your
                results you will be enrolled in our auto ship program
                and in <?=$auto_rebill_day ?> days of placing your order we will
                automatically send you a fresh one-month supply of <?= $product['name'] ?> beginning in <?=$auto_rebill_day ?> days and every one-month thereafter
                for just $<?= $product['amount'] ?> (free shipping), charged to the card you
                provide today. You may cancel anytime by emailing
                <b> <?= Yii::$app->params['EmailAddress'] ?> or calling <?= Yii::$app->params['PhoneNumber'] ?>.</b><br class="d-none d-md-block">
                No future commitments, no hassles. Cancel any time.</p>

        </div>
        <?php
        ActiveForm::end();
        ?>
        <br><br>
        <a href="<?= $next_page ?>"
           class=""><small>No
                Thanks. I
                don't want accelerated results</small></a>
    </div>
</div>


<?php
echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(Url::to(['/js/order.js']), ['depends' => 'yii\web\JqueryAsset']);

$upsell_process = Url::to(['/order/upsell-process']);
$this->registerJs(<<<JS

$(function() {
  make_order('#upsell_form', '#submitBtn', "$upsell_process");
})


JS
)
?>