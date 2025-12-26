<?php

use app\helpers\UtilityHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$session = Yii::$app->session;
$next_page = '/penaril/thankyou';
$payment_method  = 'credit_card';
$auto_rebill_day = '21';
$previous_order  = FALSE;
$product_id = 'penaril_boost_1_month';
$product = Yii::$app->params[$product_id];
if (isset($_SESSION['previous_order'])) {
    $previous_order = $_SESSION['previous_order'];
}


?>

<style>
    footer {
        display: none;
    }

    .phone-box {
        display: none;
    }
</style>

<div class="font-poppins text-[#212529]">
    <div class="" style="background-color: #F0F0F0;">
        <div class="container py-12">
            <div class="text-center font-bold text-[67px]">
                WAIT!
            </div>
            <div class="text-center text-2xl md:text-5xl font-bold  md:leading-4">
                Your Order is <span style="color: #FF0000;">Not</span> Complete!
            </div>
            <div class="mb-6 mt-10">
                <img src="/images/upsell/line.png" class="mx-auto" alt="">
            </div>
            <div class="text-center text-xl md:text-4xl">
                Scroll Down to Complete Your Order
            </div>
            <div class="my-6">
                <img src="/images/upsell/line.png" class="mx-auto" alt="">
            </div>
            <div class="hidden">
                <img src="/images/upsell/arrow_down.svg" class="mx-auto" alt="">
            </div>
        </div>
    </div>
    <div class="container pt-12 pb-16 text-center">
        <div style="color: #FF0000;" class="text-center text-2xl md:text-[42px] font-bold">
            Special Limited Time Offer
        </div>
        <div class="py-8">
            <div class="italic">
                *Available to the first 100 customers each day
            </div>
            <div class=" font-semibold  text-[22px] md:text-[35px]">
                Do you want Enhanced Results?
            </div>
        </div>
        <div class="md:text-2xl font-semibold">
            Experience <span style="color: #FF0000">Enhanced Performance</span> support with:
        </div>
        <div style="color: #FF0000;" class=" font-semibold text-4xl md:text-[42px] py-5">
            Penaril Boost
        </div>
        <div class="md:text-2xl font-semibold">
            — formulated to help your body work smarter and recover faster *
        </div>
    </div>
    <div class="bg-[#EBEBEB]">
        <div class="container py-6 md:py-16">
            <div class="grid  md:grid-cols-2">
                <div>
                    <div class="font-bold md:text-[34px]">
                        Why Add Penaril Boost?
                    </div>
                    <div class="pt-3 pb-10">
                        For Penaril or the Ultimate Package to work at its best, the body benefits from supporting healthy
                        vasodilation, circulation, and nutrient delivery. These functions play an important role in overall male vitality, energy, and recovery.
                    </div>
                    <div class="font-bold md:text-[22px] pb-3">
                        By adding Penaril Boost, you’re getting a premium formula designed to support:
                    </div>

                    <div class="pb-10">
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">Nitric oxide production and healthy blood flow*</span>
                        </div>
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">1600 mg advanced amino acid blend*</span>
                        </div>
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">Stamina, endurance, and overall performance*</span>
                        </div>
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">Muscle recovery and reduced downtime*</span>
                        </div>
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">Energy, focus, and strength*</span>
                        </div>
                        <div class="flex align-center mb-2.5">
                            <img src="/images/upsell/check-green.png" class="size-4" alt="">
                            <span class="ml-3 text-sm md:text-[18px] font-semibold">Confidence and performance from the boardroom to the bedroom*</span>
                        </div>
                    </div>
                    <div class="font-bold text-[22px]">
                        Key Ingredients:
                    </div>
                    <div class="text-[#5C757D] text-lg mt-3 md:mt-0">
                        L-Arginine • AKG – AIC – OKG – GKG
                    </div>
                </div>
                <div class="mt-8 md:mt-0">
                    <img src="/images/upsell/upsell_bottle.png" class="mx-auto" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="">
        <div class="container py-10 md:py-16">
            <div class="font-semibold text-center hidden text-[#B1B1B1] text-[26px] md:text-[52px] mb-6 tracking-tight">Performance Results Chart</div>
            <div>
                <img src="/images/upsell/new-chart.png" class="mx-auto hidden lg:block" alt="">
                <img src="/images/upsell/new-chart-mb.png" class="mx-auto block lg:hidden" alt="">
            </div>
            <p class="text-xs md:text-sm text-center italic mt-3">
                *Chart for illustrative purposes only. Based on ingredient studies and customer feedback. Individual results may vary.
            </p>
        </div>
    </div>
    <div class="py-12">
        <div class="container max-w-[940px]">
            <div style="color: #FF0000;" class="font-semibold text-center text-[30px] md:text-[52px] col-span-6 tracking-tight leading-[1.1]">
                Add Penaril Boost to Your Order
            </div>
            <div class="text-sm md:text-lg text-center my-5">
                Engineered with clinically studied ingredients shown to help support:
            </div>

            <div style="max-width: 597px; margin-left: auto; margin-right: auto;" class="col-span-6 flex flex-col justify-between my-3 md:-ml-10">
                <div class="flex align-center mb-4">
                    <img src="/images/upsell/check-green-circle.png" class="size-4" alt="">
                    <span class="tracking-tight text-sm md:font-lg ms-3">Optimal male performance*</span>
                </div>
                <div class="flex align-center mb-4">
                    <img src="/images/upsell/check-green-circle.png" class="size-4" alt="">
                    <span class="tracking-tight text-sm md:font-lg ms-3">Noticeable results with consistent use*</span>
                </div>
                <div class="flex align-center mb-4">
                    <img src="/images/upsell/check-green-circle.png" class="size-4" alt="">
                    <span class="tracking-tight text-sm md:font-lg ms-3">Healthy blood flow and nutrient delivery*</span>
                </div>
                <div class="flex align-center mb-4">
                    <img src="/images/upsell/check-green-circle.png" class="size-4" alt="">
                    <span class="tracking-tight text-sm md:font-lg ms-3">Energy, stamina, and endurance throughout the day*</span>
                </div>
                <div class="flex align-center mb-4">
                    <img src="/images/upsell/check-green-circle.png" class="size-4" alt="">
                    <span class="tracking-tight text-sm md:font-lg ms-3">Circulatory and nitric oxide support for improved wellness*</span>
                </div>
            </div>
        </div>

        <div class="mt-8 italic text-center" style="font-size: 12px;">
            *Individual results may vary.
        </div>
    </div>
    <div class="container mx-auto py-5 md:py-12">
        <div class="md:flex md:justify-center md:items-center gap-10">
            <div>
                <img src="/images/upsell/money-seal.png" class="hidden md:block mx-auto" alt="">
                <img src="/images/upsell/money-seal-mb.png" class="block md:hidden mx-auto" alt="">
            </div>
            <div class="mt-8 md:mt-0">
                <p class="text-center md:text-start text-3xl lg:text-[42px] font-semibold">
                    100% Risk-Free, Money-Back Guarantee
                </p>
                <p class="text-center md:text-start text-sm md:text-2xl py-5">
                    72% of customers add Penaril Boost to their order.
                </p>
                <p class="text-center md:text-start text-xs md:text-sm italic">
                    (Based on a 100-order internal sample size. Data reflects product selection trends, not clinical results.)
                </p>
            </div>
        </div>
    </div>

    <div class="container pt-12">

        <div class="text-center font-semibold md:text-[38px] leading-[1.6] mb-8 max-w-[800px] mx-auto">
            Penaril Boost is normally $99.95.
            <br>
            <span class="text-[#FB0318]">Save 50% </span> when you add to your order today.
        </div>
    </div>
</div>
<div class="upsell_page pb-14">


    <style>
        .help-block {
            color: #FF0000;
            font-size: 13px;
        }
    </style>
    <div>
        <?php $form = ActiveForm::begin([
            'id'                   => 'upsell_form',
            'enableAjaxValidation' => TRUE,
        ]); ?>

        <input type="hidden" name="next_page" value="<?= $next_page; ?>">
        <div class="container mb-8">
            <div style="background-color: #ECF2F4; border: 1px solid #DADADA;" class="max-w-[730px] mx-[-0.9rem] md:mx-auto py-6 ">
                <div class="flex justify-center items-center text-center mb-3">
                    <?= $form->field(
                        $model,
                        'terms'
                    )
                        ->checkbox([
                            'checked' => FALSE,
                            'labelOptions' => ['class' => 'flex items-center justify-center'],
                            'label' => '<span class="ms-1 font-poppins text-[12px] md:text-[12px]">Click the checkbox to agree to the <br class="block md:hidden"><a class="font-semibold text-[#007BFF] underline" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>'
                        ]) ?>

                </div>
                <div class="hidden text-center font-semibold md:text-2xl font-segoe">
                    Yes, I want to accelerate my results for $49.95
                </div>
            </div>
        </div>
        <div class="container">

            <button id="submitBtn"
                style="
                        max-width: 750px;
                        width: 100%;
                        background: linear-gradient(to bottom, #6EE623, #51AF17);
                        border: none;
                        border-radius: 40px;
                        padding: 18px 40px;
                        cursor: pointer;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                        text-align: center;
                    ">
                <span style="
                            font-size: 26px;
                            font-weight: 700;
                            color: #ffffff;
                            line-height: 1;
                            margin-bottom: 4px;
                        ">
                    Complete My Order!
                </span>

                <span style="
                            font-size: 14px;
                            font-weight: 500;
                            color: #ffffff;
                            line-height: 1;
                        ">
                    Yes, I want to enhance my results for $49.95
                </span>
            </button>

            <div class="">
                <div class="text-center">
                    <?php

                    echo $form->field($model, 'previous_order_id')
                        ->hiddenInput(['value' => isset($previous_order['id']) ? $previous_order['id'] : ''])
                        ->label(FALSE);
                    echo $form->field($model, 'product_id')->hiddenInput(['value' => $product_id])->label(FALSE);;

                    ?>
                </div>

                <div class="text-center my-5">
                    <a href="<?= $next_page ?>"
                        class="italic font-poppins text-center text-[14px] underline mx-auto"><span>No
                            Thanks. I
                            don't want accelerated results</span></a>
                </div>



                <div class="max-w-[730px] mx-auto font-segoe text-[#6C757D] text-xs mb-10" style="line-height: 150%;">Subscription Terms and
                    Conditions: For your convenience and to maximize your
                    results you will be enrolled in our auto ship program
                    and in <?= $auto_rebill_day ?> days of placing your order we will
                    automatically send you a fresh one-month supply of <?= $product['name'] ?> beginning in <?= $auto_rebill_day ?> days and every one-month thereafter
                    for just $<?= $product['amount'] ?> (free shipping), charged to the card you
                    provide today. You may cancel anytime by emailing
                    <span class="font-semibold"> <?= Yii::$app->params['EmailAddress'] ?> </span>or calling <span class="font-semibold"><?= Yii::$app->params['PhoneNumber'] ?>.</span>
                    No future commitments, no hassles. Cancel any time.
                </div>

            </div>
        </div>
        <?php
        ActiveForm::end();
        ?>

    </div>
</div>


<?php
echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(Url::to(['/js/order.js']), ['depends' => 'yii\web\JqueryAsset']);

$upsell_process = Url::to(['/order/upsell-process']);
$this->registerJs(
    <<<JS

$(function() {
  make_order('#upsell_form', '#submitBtn', "$upsell_process");
})


JS
)
?>