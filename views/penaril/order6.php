<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order | Penaril';
$session = Yii::$app->session;
$next_page = '/penaril/upsell';

$this->params['data'] = [
    'body_class'  => '',
    'header_class'  => 'ms-0',

];
$is_sms_page =  $session['sms_page'] ?? 'penarilorder3';

if (isset($_SESSION['sms_page'])) {
    unset($_SESSION['sms_page']);
}

?>
<style>
    .purchase-toggle-img {
        display: flex;
        gap: 8px;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 410px) {
        .toggle-img {
            width: 145px;
        }
    }

    .toggle-img {
        cursor: pointer;
        transition: transform 0.15s ease;
    }

    .toggle-img:hover {
        transform: scale(1.03);
    }
</style>





<main x-data="{open: false, imageUrl:''}" class="s3-order-page font-poppins">
    <div class="container pt-16  pb-12 md:pb-16">
        <div class="text-center font-semibold text-[25px] md:text-[40px] mb-10">
            Order and Checkout below
        </div>

        <div class="text-center">
            <ul class="inline-block text-left tracking-tight">
                <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Penaril is available for purchase exclusively through this official website to ensure quality control and consistent fulfillment.</span></li>
                <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Due to ingredient sourcing standards and production cycles, availability may be limited at times.</span></li>
                <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Penaril is fulfilled through U.S.-based manufacturing and distribution partners to support timely, discreet delivery.</span></li>
            </ul>
        </div>
    </div>
    <div class="bg-black bg-[url('/images/order/bg-black-pattern.png')] text-center">
        <div class="container">
            <div class="text-base md:text-xl text-white font-semibold pt-10 mb-10 md:mb-20">Based on your responses, <br> we’ve identified package options that may align well with your preferences.</div>
            <div class="-mb-[120px]">
                <img src="/images/order/new-order-before-after-3.png?v=1" class="mx-auto md:hidden" alt="">
                <img src="/images/order/new-order-before-after-d-3.png?v=1" class="mx-auto hidden md:inline-block" alt="">
            </div>
        </div>
    </div>
    <div class="bg-[#DEDEDE] text-center pb-24 px-4">
        <div class="pt-[180px] mb-10">
            <img src="/images/order/stars.png" alt="" class="mx-auto  scale-150 ">
        </div>

        <div class="text-sm md:text-base text-center max-w-[945px] mx-auto font-medium italic leading-[1.8em]">
            <div class="font-semibold text-lg inline-block" style="font-style: normal;">Customer Experience Highlight</div>
            <br><br>
            “What impressed me most was how seamlessly it fit into my routine and how confident I felt sticking with it. The discreet packaging and fast delivery made the experience easy.”
            <br><br>
            <b class="text-base">— Verified Customer, United States</b>
            <div class="mt-5 inline-block"><img src="/images/order/checkmark-icon.png" alt="" class="inline-block mr-3">Verified Review</div>

            <div class="mt-5 italic text-center" style="font-size: 12px;">
                *Testimonials may include dramatizations, actor portrayals, or AI-generated images. Real feedback may be edited for clarity.
                <br>Individual results vary.
            </div>
        </div>
    </div>
    <div>
        <div class="container pt-24 md:pt-44 pb-20 md:pb-48">
            <div class="flex flex-col md:flex-row mb-10">
                <div class="font-semibold tracking-tight text-[33px] leading-[1.2em] mb-10 text-center md:text-left">
                    Why Men Choose <br> <span class="text-[#FFA800]">Penaril</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="310" height="11" viewBox="0 0 310 11" fill="none" class="mx-auto md:ml-0">
                        <path d="M0.5 11C89.1667 5.66671 284.4 -3.39992 310 3.00008C245.333 4.0001 83.7 7.00011 0.5 11Z" fill="url(#paint0_linear_6180_905)" />
                        <defs>
                            <linearGradient id="paint0_linear_6180_905" x1="284" y1="-4.99891" x2="65.5001" y2="11.0009" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#ED9C00" />
                                <stop offset="1" stop-color="#EC9C00" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <div class="flex justify-end w-full">
                    <div class="max-w-[640px] tracking-tight text-sm md:text-[18px] font-medium">
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Total daily ingredient blend: 2,800 mg</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Carefully selected, research-studied ingredients</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Features proprietary PEN-EX™ and N.O.V.A.™ performance systems</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Designed to support male vitality, stamina, and confidence</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Produced and manufactured in the United States</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Discreet packaging with expedited delivery available</span>
                        </div>

                    </div>
                </div>
            </div>

            <hr>
            <div class="text-center">
                <img src="/images/order/order-money-back-badge.png" class="mx-auto my-16" alt="">
                <div class="font-semibold tracking-tight text-[33px] leading-[1.3em] mb-8">
                    Our Satisfaction Guarantee
                </div>

                <div class="md:text-lg text-start md:text-center md:font-medium mb-10">
                    Every order of Penaril is covered by a risk-free satisfaction guarantee.
                    If you’re not satisfied with your purchase, you may request a full refund in accordance with our policy. There is no obligation, and no pressure.
                    This allows you to proceed with confidence, knowing there is no financial risk in trying Penaril.
                </div>


                <ul class="inline-block text-left md:text-lg font-semibold">
                    <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>Guaranteed Results</span></li>
                    <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>100% Money Back</span></li>
                    <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>Gold Seal Approved Guarantee</span></li>
                    <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>100% Risk Free</span></li>
                </ul>
            </div>
        </div>


    </div>
    <div class="bg-black bg-[url('/images/order/bg-black-pattern.png')] text-center">
        <div class="container flex flex-col md:flex-row items-center justify-center content-center px-24 py-12 md:py-24 gap-10 md:gap-20 md:px-12">
            <img src="/images/order/USA.png" class="" alt="" style="max-width: 270px;">
            <img src="/images/order/order-money-back-badge.png" class="" alt="" style="max-width: 270px;">
        </div>
    </div>

    <div class="container pt-10">

        <div class="text-center">
            <div class="md:pb-7 text-[30px] md:text-[40px] font-semibold">
                Choose Your Package
            </div>
        </div>

    </div>
    <!--- Middle -->
    <div id="middle">

        <?php $form = ActiveForm::begin([

            'id'                   => 'make-order',
            'enableAjaxValidation' => TRUE,

            'options'     => [ // e.g., a Tailwind utility class for spacing or background color
                'class' => 'space-y-6 '
            ],
            'fieldConfig' => [ // controls the default template for each input field
                'template'     => "{label}\n{input}\n{error}",

                // label options
                'labelOptions' => ['class' => 'uppercase font-semibold text-sm',],

                // input options
                'inputOptions' => [ // for example, a common set of Tailwind classes for inputs
                    'class' => 'block w-full px-3  bg-white py-2 tracking-tight
                             text-base rounded-sm',
                    'style' => 'border: 1px solid #ccc;'
                ],


                // error message styling
                'errorOptions' => ['class' => 'text-sm text-red-600 mt-1',],
            ],
        ]); ?>

        <?= $form->field(
            $model,
            'keyword'
        )
            ->hiddenInput(['value' => (isset($_GET['keyword'])) ? $_GET['keyword'] : ''])
            ->label(FALSE) ?>
        <?= $form->field(
            $model,
            'adgroupid'
        )
            ->hiddenInput(['value' => (isset($_GET['adgroupid'])) ? $_GET['adgroupid'] : ''])
            ->label(FALSE) ?>
        <?= $form->field(
            $model,
            'utm_campaign'
        )
            ->hiddenInput(['value' => (isset($_GET['utm_campaign'])) ? $_GET['utm_campaign'] : ''])
            ->label(FALSE) ?>
        <?= $form->field(
            $model,
            'utm_content'
        )
            ->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'] : $is_sms_page])
            ->label(FALSE) ?>

        <input type="hidden" name="next_page" value="<?= $next_page ?>">
        <div class="flex flex-col gap-8">
            <style>
                @media (min-width: 768px) {
                    #subContentText {
                        order: 9999;
                    }
                }
            </style>
            <div id="subContentText">
                <div class="flex justify-center mx-auto px-4" style="max-width: 590px;">
                    <div class="flex flex-col gap-3">
                        <div class="flex gap-3 items-start">
                            <img src="/images/order6/check.png" alt="">
                            <p>
                                Cancel Anytime
                            </p>
                        </div>
                        <div class="flex gap-3 items-start">
                            <img src="/images/order6/check.png" alt="">
                            <p>
                                Free Shipping on subscriptions
                            </p>
                        </div>
                        <div class="flex gap-3 items-start">
                            <img src="/images/order6/check.png" alt="">
                            <p>
                                Lowest pricing unlocked
                            </p>
                        </div>
                        <div class="flex gap-3 items-start">
                            <img src="/images/order6/lock.png" alt="">
                            <p>
                                Subscribe & Save customers save an average of $150 per order.
                                Cancel Anytime in one click
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mx-auto p-2 " style="background-color: #EEEEEE; max-width: 500px; border-radius: 60px;">
                <div class="purchase-toggle-img">
                    <img
                        src="/images/order6/otp-selected.png"
                        data-selected="/images/order6/otp-selected.png"
                        data-unselected="/images/order6/otp.png"
                        data-type="otp"
                        class="toggle-img"
                        id="otpToggle"
                        alt="One-Time Purchase">

                    <img
                        src="/images/order6/sub.png"
                        data-selected="/images/order6/sub-selected.png"
                        data-unselected="/images/order6/sub.png"
                        data-type="sub"
                        class="toggle-img active"
                        id="subToggle"
                        alt="Subscribe & Save">
                </div>
            </div>
        </div>
        <div class="order-option-selection" style="background-color: #EEEEEE;">
            <div class="container">









                <div id="toggleContent" class="order-option-selection-bottom  -mx-4 md:mx-0">

                    <div class="option-selection py-5 my-5">
                        <?php
                        $product_1 = Yii::$app->params['order6_1_month'];
                        $product_1_otp = Yii::$app->params['order6_1_month_otp'];
                        $product_2 = Yii::$app->params['order6_1_month_ultimate'];
                        $product_2_otp = Yii::$app->params['order6_1_month_ultimate_otp'];
                        $product_3 = Yii::$app->params['order6_3_month_ultimate'];
                        $product_3_otp = Yii::$app->params['order6_3_month_ultimate_otp'];
                        ?>
                        <!-- ========================================================================OTP=============================================== -->
                        <div id="otpContent" style="display:none; max-width: 725px;" class="md:mx-auto grid px-4 items-end"
                            role="group"
                            aria-label="Basic radio toggle button group">

                            <div class="flex items-start">
                                <div class="mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_1_otp['pp_code'] ?>"
                                        data-amount="<?= $product_1_otp['amount'] ?>"
                                        data-name="<?= $product_1_otp['name'] ?>"
                                        data-sub_name="1 Month Elite OTP"
                                        data-products="Penaril"
                                        data-product_thumb="/images/order6/A.png"
                                        data-month="1"
                                        data-month_text="one-month"
                                        data-days="21"
                                        data-days2="28"
                                        data-normal_amount="400"
                                        data-save_amount="190"
                                        data-level="1 Month Elite"
                                        value="order6_1_month_otp"
                                        id="product_1_otp">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_1_otp">
                                        <img src="/images/order6/1-month-otp.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/1-month-otp-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>
                            </div>

                            <div class="flex items-start">

                                <div class="mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_2_otp['pp_code'] ?>"
                                        data-amount="<?= $product_2_otp['amount'] ?>"
                                        data-name="<?= $product_2_otp['name'] ?>"
                                        data-sub_name="Superior Strength"
                                        data-products="Penaril, Penaril Ultra, Penaril Prime"
                                        data-product_thumb="/images/order6/AB.png"
                                        data-month="1"
                                        data-month_text="one-month"
                                        data-days="21"
                                        data-days2="28"
                                        data-normal_amount="520"
                                        data-save_amount="280"
                                        data-level="1 Month Ultimate"
                                        value="order6_1_month_ultimate_otp"
                                        id="product_2_otp">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_2_otp">
                                        <img src="/images/order6/1-month-ultimate-otp.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/1-month-ultimate-otp-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>

                            </div>

                            <div class="">
                                <div class="flex items-center justify-center">
                                    <img src="/images/order/star.png" alt="">
                                    <span class="font-semibold text-[#DE0000] text-xl md:text-3xl mx-4">SPECIAL OFFER</span>
                                    <img src="/images/order/star.png" alt="">
                                </div>
                                <div class="text-center font-semibold text-sm md:text-3xl pt-px">
                                    Save HUGE and get the BEST results!
                                </div>
                            </div>

                            <div class="flex items-start">

                                <div class=" mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_3_otp['pp_code'] ?>"
                                        data-amount="<?= $product_3_otp['amount'] ?>"
                                        data-name="<?= $product_3_otp['name'] ?>"
                                        data-sub_name="3 Month Ultimate"
                                        data-products="Penaril, Penaril Ultra, Penaril Prime"
                                        data-product_thumb="/images/order6/ABC.png"
                                        data-month="3"
                                        data-month_text="three-months"
                                        data-days="77"
                                        data-days2="77"
                                        data-normal_amount="640"
                                        data-save_amount="370"
                                        data-level="3 Month Ultimate"
                                        value="order6_3_month_ultimate_otp"
                                        id="product_3_otp">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_3_otp">
                                        <img src="/images/order6/3-month-ultimate-otp.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/3-month-ultimate-otp-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>

                            </div>

                        </div>





                        <!-- ========================================================================SUB=============================================== -->
                        <div id="subContent" style="max-width: 725px;" class="md:mx-auto grid px-4 items-end">

                            <div class="flex items-start">

                                <div class="mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_1['pp_code'] ?>"
                                        data-amount="<?= $product_1['amount'] ?>"
                                        data-name="<?= $product_1['name'] ?>"
                                        data-sub_name="1 Month Elite"
                                        data-products="Penaril"
                                        data-product_thumb="/images/order6/A.png"
                                        data-month="1"
                                        data-month_text="one-month"
                                        data-days="21"
                                        data-days2="28"
                                        data-normal_amount="400"
                                        data-save_amount="190"
                                        data-level="1 Month Elite"
                                        value="order6_1_month"
                                        id="product_1">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_1">
                                        <img src="/images/order6/1-month-sub.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/1-month-sub-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>

                            </div>

                            <div class="flex items-start">

                                <div class="mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_2['pp_code'] ?>"
                                        data-amount="<?= $product_2['amount'] ?>"
                                        data-name="<?= $product_2['name'] ?>"
                                        data-sub_name="Superior Strength"
                                        data-products="Penaril, Penaril Ultra, Penaril Prime"
                                        data-product_thumb="/images/order6/AB.png"
                                        data-month="1"
                                        data-month_text="one-month"
                                        data-days="21"
                                        data-days2="28"
                                        data-normal_amount="520"
                                        data-save_amount="280"
                                        data-level="1 Month Ultimate"
                                        value="order6_1_month_ultimate"
                                        id="product_2">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_2">
                                        <img src="/images/order6/1-month-ultimate-sub.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/1-month-ultimate-sub-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>

                            </div>

                            <div class="">
                                <div class="flex items-center justify-center">
                                    <img src="/images/order/star.png" alt="">
                                    <span class="font-semibold text-[#DE0000] text-xl md:text-3xl mx-4">SPECIAL OFFER</span>
                                    <img src="/images/order/star.png" alt="">
                                </div>
                                <div class="text-center font-semibold text-sm md:text-3xl pt-px">
                                    Save HUGE and get the BEST results!
                                </div>
                            </div>

                            <div class="flex items-start">

                                <div class="mx-auto">
                                    <input type="radio"
                                        name="product_id"
                                        class="btn-check"
                                        autocomplete="off"
                                        data-pp="<?= $product_3['pp_code'] ?>"
                                        data-amount="<?= $product_3['amount'] ?>"
                                        data-name="<?= $product_3['name'] ?>"
                                        data-sub_name="3 Month Ultimate"
                                        data-products="Penaril, Penaril Ultra, Penaril Prime"
                                        data-product_thumb="/images/order6/ABC.png"
                                        data-month="3"
                                        data-month_text="three-months"
                                        data-days="77"
                                        data-days2="77"
                                        data-normal_amount="640"
                                        data-save_amount="370"
                                        data-level="3 Month Ultimate"
                                        value="order6_3_month_ultimate"
                                        id="product_3">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                        for="product_3">
                                        <img src="/images/order6/3-month-ultimate-sub.png"
                                            alt=""
                                            class="product_normal">
                                        <img src="/images/order6/3-month-ultimate-sub-selected.png"
                                            alt=""
                                            class="product_selected">
                                    </label>
                                </div>

                            </div>

                        </div>


                    </div>





                </div>
            </div>
        </div>
        <div class="order-form-section pb-10 md:pb-20">
            <div class="container max-w-[1200px] mx-auto">
                <div class="text-center text-[30px] md:text-[40px] font-semibold tracking-tight text-black pt-3 pb-14 md:pb-12">
                    Start Your Order Below
                </div>
                <div class="flex  items-center bg-gradient-to-b from-[#f9f9f9] to-[#e6e6e6] overflow-hidden rounded-md border border-[#949494]">
                    <div class="py-6 px-4 text-[28px] md:text-[54px] bg-black font-oswald text-white rounded-l-md">Step&nbsp;1</div>
                    <div class="px-5 ">Input Your Shipping Information</div>
                </div>
                <div class=" md:px-14 pt-6 pb-12 rounded-b-[10px]">

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'firstName',
                                [
                                    'options'      => ['class' => '']
                                ]
                            ) ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'lastName',
                                [
                                    'options'      => ['class' => '']
                                ]
                            ) ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'email',
                                [
                                    'options'      => ['class' => '']
                                ]
                            )
                                ->textInput()
                                ->input(
                                    'email',
                                    ['maxlength' => TRUE]
                                ) ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'phone',
                                [
                                    'options'      => ['class' => '']
                                ]
                            )
                                ->textInput()
                                ->input(
                                    'tel',
                                    ['maxlength' => TRUE]
                                ); ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'shippingAddress1',
                                ['options'      => ['class' => '']]
                            ); ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'shippingCity',
                                ['options'      => ['class' => '']]
                            ); ?>
                        </div>
                        <div class="form-input">
                            <?= $form->field(
                                $model,
                                'shippingZip',
                                ['options'      => ['class' => '']]
                            )
                                ->input('tel'); ?>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="form-input">
                                <?= $form->field(
                                    $model,
                                    'shippingCountry',
                                    [
                                        'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm  tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base', 'style' => 'border: 1px solid #ccc;'],
                                        'options'      => ['class' => '']
                                    ]
                                )
                                    ->dropDownList(
                                        $model->getCountries(),
                                        ['onchange' => 'getState(this.value, "[name=\'OrderForm[shippingState]\']")']
                                    ); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field(
                                    $model,
                                    'shippingState',
                                    [
                                        'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base', 'style' => 'border: 1px solid #ccc;'],
                                        'options'      => ['class' => '']
                                    ]
                                )
                                    ->dropDownList(
                                        $model->getStates(),
                                        ['prompt' => 'State']
                                    ); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="bg-[#a7d248] bg-gradient-to-b from-[#a7d248] to-[#5aa207] leading-none drop-shadow-[-2px_2px_1px_rgba(0,0,0,0.3)] rounded-full text-2xl md:text-[40px] py-2.5 text-white font-semibold cursor-pointer max-w-[220px] md:max-w-[390px] font-oswald w-full block mx-auto  uppercase "
                    type="button"
                    id="button_order_step_one">CONTINUE TO STEP 2
                </button>
                <br><br>
                <div>
                    <img src="/images/secure-logos2.png" class="mx-auto" alt="">
                </div>
            </div>

            <div class="order-form-box w-100"
                id="order_step_two"
                style="display: none;">
                <div class="order-form-title w-100 d-block">
                    <span class="step-number"><span>Step 2:</span></span>
                    Choose your Payment Method
                </div>
                <div class="order-form-data w-100 d-block">
                    <div class="payement-selection-box w-100 d-block horizontal-center">
                        <div class="btn-group"
                            role="group"
                            aria-label="Basic radio toggle button group">
                            <input type="radio"
                                class="btn-check"
                                name="OrderForm[payment_processor]"
                                value="credit_card"
                                id="cc_option"
                                autocomplete="off"
                                checked>
                            <label class="btn btn-outline-primary"
                                for="cc_option"> <span class="selection-caption w-100 d-block">Pay with<br>
                                    Credit or Debit Card</span> <span class="w-100 d-block"><img
                                        src="/images/credit-cards.png"
                                        alt=""
                                        class="img-fluid d-block m-auto"></span>
                            </label>
                            <input type="radio"
                                class="btn-check"
                                name="OrderForm[payment_processor]"
                                value="paypal"
                                id="pp_option"
                                autocomplete="off">
                            <label class="btn btn-outline-primary"
                                for="pp_option"> <span class="selection-caption w-100 d-block">&nbsp;<br>
                                    PAY WITH PAYPAL</span><span class=""></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container max-w-[1200px] mx-auto">

                <div class="order-form-box mt-10"
                    id="order_step_three"
                    style="display: none;">
                    <div class="flex  items-center bg-gradient-to-b from-[#f9f9f9] to-[#e6e6e6] overflow-hidden rounded-md border border-[#949494]">
                        <div class="py-6 px-4 text-[28px] md:text-[54px] bg-black font-oswald text-white rounded-l-md">Step&nbsp;2</div>
                        <div class="px-5 ">Enter Credit Card Information</div>
                    </div>
                    <div class="md:px-14 pb-10 mt-6">

                        <div class="order-form-data">
                            <input type="hidden"
                                name="OrderForm[creditCardType]"
                                id="cc_type">
                            <div class="grid gap-4 grid-cols-12">
                                <div class="col-span-12 md:col-span-6" id="cc_container">
                                    <?= $form->field(
                                        $model,
                                        'cardNumber',
                                        [
                                            'inputOptions' => ['placeholder' => 'Card Number'],
                                            'options'      => ['class' => ' cc_field']
                                        ]
                                    )
                                        ->input(
                                            'tel',
                                            ['maxlength' => TRUE]
                                        ); ?>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <?= $form->field(
                                        $model,
                                        'fields_expmonth',
                                        [
                                            'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base', 'style' => 'border: 1px solid #ccc;'],
                                            'options'      => ['class' => ' cc_field']
                                        ]
                                    )
                                        ->dropDownList(
                                            $model->getMonths(),
                                            [
                                                'prompt'   => [
                                                    'text'    => 'Month',
                                                    'options' => [
                                                        'disabled' => TRUE,
                                                        'selected' => TRUE
                                                    ]
                                                ],
                                                'onchange' => '$("[name=\'OrderForm[fields_expyear]\']").blur();'
                                            ]
                                        ); ?>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <?= $form->field(
                                        $model,
                                        'fields_expyear',
                                        [
                                            'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base', 'style' => 'border: 1px solid #ccc;'],
                                            'options'      => ['class' => ' cc_field']
                                        ]
                                    )
                                        ->dropDownList(
                                            $model->getYears(),
                                            [
                                                'prompt'   => [
                                                    'text'    => 'Year',
                                                    'options' => [
                                                        'disabled' => TRUE,
                                                        'selected' => TRUE
                                                    ]
                                                ],
                                                'onchange' => '$("[name=\'OrderForm[fields_expmonth]\']").blur();'
                                            ]
                                        ); ?>
                                </div>
                                <div class="col-span-12 md:col-span-6">
                                    <?= $form->field(
                                        $model,
                                        'cvv',
                                        [
                                            'inputOptions' => ['placeholder' => 'CVV'],
                                            'options'      => ['class' => ' cc_field mb-0']
                                        ]
                                    )
                                        ->textInput()
                                        ->input(
                                            'tel',
                                            ['maxlength' => TRUE]
                                        ); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="w-full mx-auto mt-10 hidden" id="order_summary">
                    <div class="flex items-center justify-between bg-black text-white text-[11px] md:text-lg py-2.5 pe-2.5 ps-5 md:ps-20">
                        <div>Items</div>
                        <div>Total Price</div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-black">
                            <div class="flex items-center py-2.5 px-2.5">
                                <div class="max-w-[90px] md:max-w-[210px] w-full me-4 md:me-10">
                                    <img id="product_thumb" class="w-full">
                                </div>
                                <div style="min-width: 200px;">
                                    <div class="font-semibold text-[11px] md:text-lg" id="prod_level"></div>
                                    <div class="font-semibold text-[11px] md:text-base" id="product_list">
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="text-[11px] md:text-lg">$<span id="total"></span></div>
                            </div>
                        </div>
                        <div class="w-full h-px bg-black"></div>
                        <div class="flex items-center justify-between text-black">
                            <div class="flex items-center py-2.5 px-2.5">
                                <div class="max-w-[90px] md:max-w-[210px] w-full me-4 md:me-10">
                                    <img src="/images/shipping_small.png" class="w-full">
                                </div>
                                <div>
                                    <div class="font-semibold text-[11px] md:text-lg">Express Shipping</div>
                                    <div class="font-semibold text-[11px] md:text-base">(1-2 Day Shipping)
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="text-[11px] md:text-lg">FREE</div>
                            </div>
                        </div>
                        <div class="w-full h-px bg-black"></div>
                        <div class="flex justify-end mt-5">
                            <div class="max-w-[340px] w-full text-lg text-black">
                                <div class="flex items-center justify-between py-px">
                                    <div>Shipping</div>
                                    <div>$0.00</div>
                                </div>
                                <div class="flex items-center justify-between py-px">
                                    <div>Tax</div>
                                    <div>$0.00</div>
                                </div>
                                <div class="h-px w-full bg-[#808080]"></div>
                                <div class="flex items-center justify-between py-px">
                                    <div class="font-bold">Total</div>
                                    <div class="text-lg font-bold">$<span id="total"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-form-box "
                    id="order_footer"
                    style="display: none;">
                    <div class="mt-14 bg-[#ebfbff] border border-[#d1d4d5]">
                        <?= $form->field(
                            $model,
                            'terms',
                            ['options' => ['id'    => 'terms_check']]
                        )
                            ->checkbox([
                                'checked' => FALSE,
                                'class' => 'transform scale-150',
                                'labelOptions' => ['class' => 'flex items-center py-2.5 ps-2.5'],
                                'label' => '<span class="ms-4">Click the checkbox to agree to the <a id="subtext" class="font-semibold text-[#337ab7]" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>'
                            ]) ?>
                    </div>
                    <div class="mt-8">
                        <?= \yii\helpers\Html::submitButton(
                            '<span>Complete My Order!</span>',
                            [
                                'class' => 'cc_field bg-[#a7d248] bg-gradient-to-b from-[#a7d248] to-[#5aa207] font-oswald leading-none drop-shadow-[-2px_2px_1px_rgba(0,0,0,0.3)] rounded-full text-2xl md:text-[40px] py-2.5 text-white font-semibold  w-full block mx-auto uppercase',
                                'id'    => 'button_complete_order'
                            ]
                        ) ?>
                        <div id="paypal_button_container"
                            class="pp_field"
                            style="display: none;"></div>
                    </div>



                    <div class="mx-auto text-black mt-5 leading-6 text-[12px] md:text-base"
                        id="terms_text"><span class="fw-semibold">Subscribe and Save Terms and Conditions:</span>
                        For your convenience and to maximize your results
                        you will be enrolled in our auto ship program and in
                        <span class="days"></span> days of placing your order we will automatically
                        send you a fresh <span class="month"></span> supply
                        of the <span class="name"></span> beginning in <span class="days2"></span>
                        days and every <span class="month"></span>
                        thereafter for just $<span class="amount"></span>
                        (free shipping), charged to the card you provide
                        today. You may cancel anytime by emailing
                        <a class="font-semibold" href="mailto:<?= Yii::$app->params['EmailAddress'] ?>"><?= Yii::$app->params['EmailAddress'] ?></a>
                        or calling
                        <a class="font-semibold" href="tel:<?= Yii::$app->params['PhoneNumber'] ?>"><?= Yii::$app->params['PhoneNumber'] ?></a>.
                        No future commitments, no hassles. Cancel any time.
                    </div>
                    <div class="border border-[#a4a4a4]  text-[#a4a4a4] mt-20 py-2.5 px-5 text-[12px]">
                        † Disclaimer: These statements have not been evaluated by the Food and Drug Administration.
                        These products are not intended to diagnose, treat, cure or prevent any disease. Product results may vary from person to person
                    </div>
                </div>

            </div>

        </div>
        <div id="shipping_price" class="hidden">0</div>
        <?php ActiveForm::end(); ?>
    </div>
    <!--- /Middle -->
</main>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('subToggle').click();
    });
    const toggles = document.querySelectorAll('.toggle-img');

    const otpContent = document.getElementById('otpContent');
    const subContent = document.getElementById('subContent');
    const subContentText = document.getElementById('subContentText');

    toggles.forEach(img => {
        img.addEventListener('click', () => {
            toggles.forEach(i => {
                i.src = i.dataset.unselected;
                i.classList.remove('active');
            });

            img.src = img.dataset.selected;
            img.classList.add('active');

            if (img.dataset.type === 'otp') {
                otpContent.style.display = 'block';
                subContent.style.display = 'none';
                subContentText.style.display = 'none';
            } else {
                otpContent.style.display = 'none';
                subContent.style.display = 'block';
                subContentText.style.display = 'block';
            }
        });
    });
</script>


<?php

echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(
    Url::to(['/js/cleave.js']),
    ['depends' => 'yii\web\JqueryAsset']
);
$this->registerJsFile(
    Url::to(['/js/order.js?v=1.01']),
    ['depends' => 'yii\web\JqueryAsset']
);
$this->registerJs(
    <<<JS
$(document).ready(function(){
  var order_form = $('#make-order');

  make_order("#make-order", "#button_complete_order", '/order/make-order','no-message');
  
  // Credit Card 
  var cleave = new Cleave('#orderform-cardnumber', {
    delimiter: '-',
    creditCard: true,
    onCreditCardTypeChanged: function (type) {
      type = type.split("15")[0];
      $('#cc_type').val('');
      $('#cc_container ul.cc-list li').removeClass('active');

      if (type != 'unknown' && type != 'uatp' && type != 'maestro') {
        $('#cc_type').val(type);
        $('#cc_container ul.cc-list li.'+ type).addClass('active');
      }
    }
  });

  
    $(document).on('change', 'input[name="product_id"]', function () {
        if (this.id === 'product_1_otp' || this.id === 'product_2_otp' || this.id === 'product_3_otp') {
            console.log('hide');
            $('#terms_text').hide();
            $('#subtext').html('Subscription Terms and Conditions.');
        } else {
            $('#terms_text').show();
            $('#subtext').html('Subscribe and Save Terms and Conditions.');
            
        }
    });

  // Order Options Event
  $(document).on('change', 'input[name="product_id"]', function(){
    var amount = $(this).data('amount');
    var normal_amount = $(this).data('normal_amount');
    var save_amount = $(this).data('save_amount');
    var thumb = $(this).data('product_thumb');
    var sub_name = $(this).data('sub_name');
    var prod_level = $(this).data('level');
    var product_list = $(this).data('products');
    var month = $(this).data('month');
    var month_text = $(this).data('month_text');
    var days = $(this).data('days');
    var days2 = $(this).data('days2');
    var total = amount;

    $('#order_summary #product_thumb').attr('src', thumb);
    $('#order_summary #product_sub_name').text(sub_name);
    $('#order_summary #prod_level').text(prod_level);
    $('#order_summary #product_list').html(product_list);
    $('#order_summary #product_amount').text(amount.toFixed(2));
    $('#order_summary #normal_amount').text(normal_amount.toFixed(2));
    $('#order_summary #save_amount').text(save_amount.toFixed(2));
    $('#order_summary #total').text(total.toFixed(2));

    $('#terms_text .month').text(month_text);
    $('#terms_text .name').text(sub_name);
    $('#terms_text .days').text(days);
    $('#terms_text .days2').text(days2);
    $('#terms_text .amount').text(total.toFixed(2));
  });

  // Select First Option by default
  $('input[name="product_id"]:last').trigger('click');
  
  // Order Step 1 Button Event
  $('#button_order_step_one').on('click', function(e){
    e.preventDefault();
    order_form.yiiActiveForm('validateAttribute', 'orderform-firstname');
    order_form.yiiActiveForm('validateAttribute', 'orderform-lastname');
    order_form.yiiActiveForm('validateAttribute', 'orderform-email');
    order_form.yiiActiveForm('validateAttribute', 'orderform-phone');
    order_form.yiiActiveForm('validateAttribute', 'orderform-shippingaddress1');
    order_form.yiiActiveForm('validateAttribute', 'orderform-shippingcity');
    order_form.yiiActiveForm('validateAttribute', 'orderform-shippingcountry');
    order_form.yiiActiveForm('validateAttribute', 'orderform-shippingstate');
    order_form.yiiActiveForm('validateAttribute', 'orderform-shippingzip');

    if($('#order_step_one').has('.is-invalid').length === 0 && check_form_fields('#order_step_one')) {
      $.when(
        $.post('/order/step-one', order_form.serialize())
      ).done(function() {
        $('#order_summary, #order_step_three, #order_footer').show();
        $('html, body').animate({ scrollTop: $('#order_step_three').offset().top - 50 }, 200);
      });
    }
  });

  // Payment Method Event
  $(document).on('change', 'input[name="OrderForm[payment_processor]"]', function () {
    if($(this).val() == 'credit_card') {
      $('#order_step_three').show();
      $(".cc_field").show();
      $(".pp_field").hide(); 
      $(".cc_field input, .cc_field select").blur();
    } else {
      $('#order_step_three').hide();
      $(".cc_field").hide();
      $(".pp_field").show();
      $(".cc_field input, .cc_field select").blur(); 
    }
  });

  // Validate form fields
  function check_form_fields(step) {
    var checking = 0;

    $.each($(step + " input[aria-required=true], #orderform-shippingstate"), function (index) {
      if ($(this).val() == '') checking++
    });
      
    return (checking == 0) ? true : false;
  }
});
JS
);
?>