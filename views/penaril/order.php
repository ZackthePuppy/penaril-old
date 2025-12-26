<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order | Penaril';

$next_page = '/penaril/upsell'

?>
    <main x-data="{open: false, imageUrl:''}" class="s3-order-page font-poppins">
        <div class="container pt-16  pb-12 md:pb-16">
            <div class="text-center font-semibold text-[25px] md:text-[40px] mb-10">
                Order and Checkout below
            </div>

            <div class="text-center">
                <ul class="inline-block text-left tracking-tight">
                    <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Penaril is exclusively sold on this official website</span></li>
                    <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Stocks may go out due to rarity of its super ingredients</span></li>
                    <li class="flex mb-3 items-start md:text-[17px]"><img src="/images/order/checkmark-icon.png" alt="" class="mr-3"><span>Currently, stocks are: LOW; see below for order options and pricing</span></li>
                </ul>
            </div>
        </div>
        <div class="bg-black bg-[url('/images/order/bg-black-pattern.png')] text-center">
            <div class="container">
                <div class="text-base md:text-xl text-white font-semibold pt-10 mb-10 md:mb-20">Based on your results,<br> we have 3 options that will fit your needs</div>
                <div class="-mb-[120px]">
                    <img src="/images/order/order-before-after-3.png" class="mx-auto md:hidden" alt="">
                    <img src="/images/order/order-before-after-d-3.png" class="mx-auto hidden md:inline-block" alt="">
                </div>
            </div>
        </div>
        <div class="bg-[#DEDEDE] text-center pb-24 px-4">
            <div class="pt-[180px] mb-10">
                <img src="/images/order/stars.png" alt="" class="mx-auto  scale-150 ">
            </div>

            <div class="text-sm md:text-base text-center max-w-[945px] mx-auto font-medium italic leading-[1.8em]">
                "Male enhancement pills are a dime a dozen. Penaril is different. It's the first male enhancement pill that actually has a super potent formula that WORKS! My sex drive is higher, my libido is way improved, and my erections are rock hard now, and this was just my first few weeks. I can't imagine how my sex life will be after 6 months. Every day just gets better and better, and the sex I have with my wife feels like when we first met. Penaril is seriously the best male enhancement pill on the planet."<br><br>
                <b class="text-base">- Alex’s Wife of 20 years, from Cincinnati OH</b><br><br>

                <div class=" inline-block"><img src="/images/order/checkmark-icon.png" alt="" class="inline-block mr-3">Verified Review</div>
            </div>
        </div>
        <div>
            <div class="container pt-24 md:pt-44 pb-20 md:pb-48">
                <div class="flex flex-col md:flex-row mb-10">
                    <div class="font-semibold tracking-tight text-[33px] leading-[1.2em] mb-10 text-center md:text-left">
                        Penaril is the<br> <span class="text-[#FFA800]">Gold Standard</span> of<br>  Male Enhancement
                        <svg xmlns="http://www.w3.org/2000/svg" width="310" height="11" viewBox="0 0 310 11" fill="none" class="mx-auto md:ml-0">
                            <path d="M0.5 11C89.1667 5.66671 284.4 -3.39992 310 3.00008C245.333 4.0001 83.7 7.00011 0.5 11Z" fill="url(#paint0_linear_6180_905)"/>
                            <defs>
                                <linearGradient id="paint0_linear_6180_905" x1="284" y1="-4.99891" x2="65.5001" y2="11.0009" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#ED9C00"/>
                                    <stop offset="1" stop-color="#EC9C00"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>
                    <div class="mx-auto max-w-[640px] tracking-tight text-sm md:text-[18px] font-medium">
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">4 capsules a day</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">2800mgs of highly potent male performance ingredients</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">3 ingredients with a highly standardized extract</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Only supplement with PEN-EX and N.O.V.A. technology</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">All 3 elements of male performance, testosterone, sexual enhancement and peak erection quality</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Never sold in Stores, or sits on the shelves for months and months </span>

                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Fresh from the Laboratory to your doorstep, in discreet packaging, 2-day express shipping</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">Made, produced, designed, formulated ONLY in the USA</span>
                        </div>
                        <div class="flex items-center mb-7">
                            <img src="/images/order/checkmark-icon.png" alt="">
                            <span class="ml-3.5 md:ml-7 md:text-xl">100% industry best, iron-clad 100% money back guarantee!</span>
                        </div>

                    </div>
                </div>

                <hr>
                <div class="text-center">
                    <img src="/images/order/order-money-back-badge.png" class="mx-auto my-16" alt="">
                    <div class="font-semibold tracking-tight text-[33px] leading-[1.3em] mb-8">
                        For Men that truly care about RESULTS
                    </div>

                    <div class="md:text-lg md:font-medium mb-10">Most supplement companies talk a big game, but when it comes to results, they’re <br class="hidden md:inline-block"> afraid to stand behind their product.</div>


                    <ul class="inline-block text-left  pl-[3em] md:text-lg font-semibold">
                        <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>Guaranteed Results</span></li>
                        <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>100% Money Back</span></li>
                        <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>Gold Seal Approved Guarantee</span></li>
                        <li class="flex mb-3 items-center"><img src="/images/order/check.png" class="size-5 mr-3" alt=""><span>100% Risk Free</span></li>
                    </ul>
                </div>
            </div>


        </div>
        <div class="bg-black bg-[url('/images/order/bg-black-pattern.png')] text-center">
            <div class="container flex flex-col md:flex-row justify-center content-center px-24 py-12 md:py-24 gap-10 md:gap-20 md:px-12">
                <img src="/images/order/USA.png" class="" alt="">
                <img src="/images/order/order-money-back-badge.png" class="" alt="">

            </div>
        </div>

        <div class="container pt-24">

            <div class="text-center pt-8 ">
                <div class="pb-10 md:pb-7 text-[30px] md:text-[40px] font-semibold">
                    Select your preferred package below
                </div>

            </div>

        </div>
        <!--- Middle -->
        <div id="middle">

            <?php $form = ActiveForm::begin([

                'id'                   => 'make-order',
                'enableAjaxValidation' => TRUE,

                'options'     => [// e.g., a Tailwind utility class for spacing or background color
                    'class' => 'space-y-6 '],
                'fieldConfig' => [// controls the default template for each input field
                    'template'     => "{label}\n{input}\n{error}",

                    // label options
                    'labelOptions' => ['class' => 'hidden',],

                    // input options
                    'inputOptions' => [// for example, a common set of Tailwind classes for inputs
                        'class' => 'block w-full px-3 md:px-5 bg-white py-2 tracking-tight
                             text-base rounded-md'],

                    // error message styling
                    'errorOptions' => ['class' => 'text-sm text-red-600 mt-1',],],]); ?>

            <?= $form->field($model,
                'keyword')
                ->hiddenInput(['value' => (isset($_GET['keyword'])) ? $_GET['keyword'] : ''])
                ->label(FALSE) ?>
            <?= $form->field($model,
                'adgroupid')
                ->hiddenInput(['value' => (isset($_GET['adgroupid'])) ? $_GET['adgroupid'] : ''])
                ->label(FALSE) ?>
            <?= $form->field($model,
                'utm_campaign')
                ->hiddenInput(['value' => (isset($_GET['utm_campaign'])) ? $_GET['utm_campaign'] : ''])
                ->label(FALSE) ?>
            <?= $form->field($model,
                'utm_content')
                ->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'] : ''])
                ->label(FALSE) ?>

            <input type="hidden" name="next_page" value="<?= $next_page ?>">
            <div class="order-option-selection">
                <div class="container">

                    <div class="order-option-selection-bottom  -mx-4 md:mx-0">

                        <div class="option-selection">
                            <?php
                            $product_1 = Yii::$app->params['penaril_elite_1_month_o1'];
                            $product_2 = Yii::$app->params['penaril_superior_1_month_o1'];
                            $product_3 = Yii::$app->params['penaril_maximum_1_months_o1'];
                            ?>
                            <div class="max-w-[1600px] md:mx-auto grid md:px-4 md:grid-cols-3 gap-3 items-end"
                                 role="group"
                                 aria-label="Basic radio toggle button group">
                                <div class="mx-auto mb-10">
                                    <input type="radio"
                                           name="product_id"
                                           class="btn-check"
                                           autocomplete="off"
                                           data-pp="<?= $product_1['pp_code'] ?>"
                                           data-amount="<?= $product_1['amount'] ?>"
                                           data-name="<?= $product_1['name'] ?>"
                                           data-sub_name="Elite Strength"
                                           data-products="Penaril"
                                           data-product_thumb="/images/order/penaril/A.png"
                                           data-month="1"
                                           data-month_text="one-month"
                                           data-normal_amount="400"
                                           data-save_amount="190"
                                           data-level="Intermediate Expansion Level"
                                           value="penaril_elite_1_month_o1"
                                           id="product_1">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                           for="product_1">
                                        <img src="/images/order/penaril/2-04-2025/1-ELITE-STRENGTH.png"
                                             alt=""
                                             class="product_normal">
                                        <img src="/images/order/penaril/2-04-2025/1-ELITE-STRENGTH-SELECTED.png"
                                             alt=""
                                             class="product_selected">
                                    </label>
                                </div>
                                <div class="mx-auto mb-10">
                                    <input type="radio"
                                           name="product_id"
                                           class="btn-check"
                                           autocomplete="off"
                                           data-pp="<?= $product_2['pp_code'] ?>"
                                           data-amount="<?= $product_2['amount'] ?>"
                                           data-name="<?= $product_2['name'] ?>"
                                           data-sub_name="Superior Strength"
                                           data-products="Penaril and Penaril Ultra"
                                           data-product_thumb="/images/order/penaril/AB.png"
                                           data-month="1"
                                           data-month_text="one-month"
                                           data-normal_amount="430"
                                           data-save_amount="190"
                                           data-level="Superior Expansion Level"
                                           value="penaril_elite_1_month_o1"
                                           id="product_2">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                           for="product_2">
                                        <img src="/images/order/penaril/2-04-2025/2-SUPERIOR-STRENGTH-.png"
                                             alt=""
                                             class="product_normal">
                                        <img src="/images/order/penaril/2-04-2025/2-SUPERIOR-STRENGTH-SELECTED.png"
                                             alt=""
                                             class="product_selected">
                                    </label>
                                </div>
                                <div class="mx-auto mb-10">
                                    <input type="radio"
                                           name="product_id"
                                           class="btn-check"
                                           autocomplete="off"
                                           data-pp="<?= $product_3['pp_code'] ?>"
                                           data-amount="<?= $product_3['amount'] ?>"
                                           data-name="<?= $product_3['name'] ?>"
                                           data-sub_name="Maximum Strength "
                                           data-products="Penaril, Penaril Ultra, Penaril Prime"
                                           data-product_thumb="/images/order/penaril/ABC.png"
                                           data-month="1"
                                           data-month_text="one-month"
                                           data-normal_amount="460"
                                           data-save_amount="190"
                                           data-level="Maximum Expansion Level"
                                           value="penaril_maximum_1_months_o1"
                                           id="product_3">
                                    <label class="btn btn-outline-primary cursor-pointer"
                                           for="product_3">
                                        <img src="/images/order/penaril/2-04-2025/3-MAXIMUM-STRENGTH.png"
                                             alt=""
                                             class="product_normal">
                                        <img src="/images/order/penaril/2-04-2025/3-MAXIMUM-STRENGTH-SELECTED.png"
                                             alt=""
                                             class="product_selected">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-form-section pb-10 md:pb-20">
                <div class="container max-w-[780px] mx-auto">
                    <div class="max-w-[400px] w-full mx-auto mt-10" id="order_summary">
                        <div class="font-medium text-[25px] text-[#E4BB5B] tracking-tight bg-[#000] py-3 ps-8  rounded-t-[10px]">
                            Your Cart Summary
                        </div>
                        <div class="bg-gradient-to-b from-[#F2F2F2] to-[#D5D5D5] px-4 py-8 rounded-b-[10px] border-[2px] border-[#D9D9D9] border-t-0">
                            <div class="grid grid-cols-12">
                                <div class="col-span-7">
                                    <div class="font-semibold mb-4">
                                        Package Selected
                                        <div class="font-normal text-[14px]" id="product_list">
                                        </div>
                                    </div>
                                    <div class="font-semibold">
                                        Result Level
                                        <div class="font-normal text-[14px]"  id="prod_level"></div>
                                    </div>
                                </div>
                                <div class="col-span-5 flex items-center"><img id="product_thumb" class="w-full"></div>
                            </div>
                            <div class="text-right border-t-[1px] border-b-[1px] border-[#B5B5B5] py-4 my-4 text-[16px]">

                                <div class="grid grid-cols-10">
                                    <div class="col-span-6 font-semibold">Total Before
                                        Savings:
                                    </div>
                                    <div class="col-span-4">$<span id="normal_amount"></span></div>
                                </div>
                                <div class="grid grid-cols-10">
                                    <div class="col-span-6 font-semibold">Shipping Fee:</div>
                                    <div class="col-span-4">FREE (Express)</div>
                                </div>
                                <div class="grid grid-cols-10">
                                    <div class="col-span-6 font-semibold">Savings:</div>
                                    <div class="col-span-4">$<span id="save_amount"></span></div>
                                </div>
                            </div>

                            <div class="text-right grid grid-cols-10 text-[16px]">
                                <div class="col-span-6 ">Pay Today:</div>
                                <div class="col-span-4 font-semibold" >$<span id="total"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center text-xl md:text-3xl font-semibold tracking-tight pt-28 md:pt-44 pb-10">
                        Start Your Order Below
                    </div>
                    <div class="font-medium text-xl md:text-3xl text-[#E4BB5B] tracking-tight bg-[#000] py-3 ps-7 md:ps-14 rounded-t-[10px]">
                        STEP 1
                    </div>
                    <div class="bg-[#E4E4E4] px-7 md:px-14 pb-12 rounded-b-[10px]">
                        <div class="md:text-xl font-medium py-5">
                            Shipping Information
                        </div>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="form-input">
                                <?= $form->field($model,
                                    'firstName',
                                    ['inputOptions' => ['placeholder' => 'First Name'],
                                        'options'      => ['class' => '']]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'lastName',
                                    ['inputOptions' => ['placeholder' => 'Last Name'],
                                        'options'      => ['class' => '']]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'email',
                                    ['inputOptions' => ['placeholder' => 'Email Address'],
                                        'options'      => ['class' => '']])
                                    ->textInput()
                                    ->input('email',
                                        ['maxlength' => TRUE]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'phone',
                                    ['inputOptions' => ['placeholder' => 'Phone'],
                                        'options'      => ['class' => '']])
                                    ->textInput()
                                    ->input('tel',
                                        ['maxlength' => TRUE]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingAddress1',
                                    ['inputOptions' => ['placeholder' => 'Address'],
                                        'options'      => ['class' => '']]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingCity',
                                    ['inputOptions' => ['placeholder' => 'City'],
                                        'options'      => ['class' => '']]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingZip',
                                    ['inputOptions' => ['placeholder' => 'Zip'],
                                        'options'      => ['class' => '']])
                                    ->input('tel'); ?>
                            </div>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-input">
                                    <?= $form->field($model,
                                        'shippingCountry',
                                        ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-2 rounded-md tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                            'options'      => ['class' => '']])
                                        ->dropDownList($model->getCountries(),
                                            ['onchange' => 'getState(this.value, "[name=\'OrderForm[shippingState]\']")']); ?>
                                </div>
                                <div class="form-input">
                                    <?= $form->field($model,
                                        'shippingState',
                                        ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-2 rounded-md tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                            'options'      => ['class' => '']])
                                        ->dropDownList($model->getStates(),
                                            ['prompt' => 'State']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn-gradient rounded-xl py-2.5 text-white font-semibold cursor-pointer max-w-[352px] w-full block mx-auto text-[17px] shadow-[4px_6px_23px_0_rgba(21,200,157,0.49)] uppercase mt-16"
                            type="button"
                            id="button_order_step_one">CONTINUE TO STEP 2
                    </button>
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

                <div class="container max-w-[780px] mx-auto">

                    <div class="order-form-box"
                         id="order_step_three"
                         style="display: none;">
                        <div class="font-medium text-xl  md:text-3xl text-[#E4BB5B] tracking-tight bg-[#000] py-3 ps-7 md:ps-14 mt-16  rounded-t-[10px]" id="step-2">
                            STEP 2
                        </div>
                        <div class="bg-[#E4E4E4] px-7 md:px-14 pb-9 rounded-b-[10px]">
                            <div class="md:text-xl font-medium py-5 md:flex items-center">
                                <div class="mb-5 md:mb-0">ENTER YOUR CARD
                                    INFORMATION
                                </div>
                                <img src="/images/order/cc_icons.png"
                                     class="md:ml-10"
                                     alt="">
                            </div>
                            <div class="order-form-data">
                                <input type="hidden"
                                       name="OrderForm[creditCardType]"
                                       id="cc_type">
                                <div class="grid gap-4 grid-cols-12">
                                    <div class="col-span-12 md:col-span-5" id="cc_container">
                                        <?= $form->field($model,
                                            'cardNumber',
                                            ['inputOptions' => ['placeholder' => 'Card Number'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->input('tel',
                                                ['maxlength' => TRUE]); ?>
                                    </div>
                                    <div class="col-span-4 md:col-span-2">
                                        <?= $form->field($model,
                                            'fields_expmonth',
                                            ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-2 bg-white py-2 rounded-md tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->dropDownList($model->getMonths(),
                                                ['prompt'   => ['text'    => 'Month',
                                                    'options' => ['disabled' => TRUE,
                                                        'selected' => TRUE]],
                                                    'onchange' => '$("[name=\'OrderForm[fields_expyear]\']").blur();']); ?>
                                    </div>
                                    <div class="col-span-4 md:col-span-2">
                                        <?= $form->field($model,
                                            'fields_expyear',
                                            ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-2 bg-white py-2 rounded-md tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->dropDownList($model->getYears(),
                                                ['prompt'   => ['text'    => 'Year',
                                                    'options' => ['disabled' => TRUE,
                                                        'selected' => TRUE]],
                                                    'onchange' => '$("[name=\'OrderForm[fields_expmonth]\']").blur();']); ?>
                                    </div>
                                    <div class="col-span-4 md:col-span-3">
                                        <?= $form->field($model,
                                            'cvv',
                                            ['inputOptions' => ['placeholder' => 'CVV'],
                                                'options'      => ['class' => ' cc_field mb-0']])
                                            ->textInput()
                                            ->input('tel',
                                                ['maxlength' => TRUE]); ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="order-form-box "
                         id="order_footer"
                         style="display: none;">
                        <div class="mt-8">
                            <?= \yii\helpers\Html::submitButton('<span>Complete My Order!</span>',
                                ['class' => 'cc_field   btn-gradient rounded-xl py-2.5 text-white font-semibold max-w-[352px] w-full block mx-auto text-[17px] shadow-[4px_6px_23px_0_rgba(21,200,157,0.49)] uppercase mt-16',
                                    'id'    => 'button_complete_order']) ?>
                            <div id="paypal_button_container"
                                 class="pp_field"
                                 style="display: none;"></div>
                        </div>
                        <div class="mt-14">
                            <?= $form->field($model,
                                'terms',
                                ['options' => ['id'    => 'terms_check', ]])
                                ->checkbox(['checked' => TRUE,
                                    'labelOptions'=>['class'=>'flex items-center justify-center'],
                                    'label' => '<span class="ms-1 text-[10px]">Click the checkbox to agree to the <a class="font-semibold" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>'
                                ]) ?>
                        </div>



                        <div class="max-w-[650px] mx-auto text-black text-[10px] mt-5 leading-6"
                             id="terms_text"><span class="fw-semibold">Subscription Terms and Conditions:</span>
                            For your convenience and to maximize your results
                            you will be enrolled in our auto ship program and in
                            21 days of placing your order we will automatically
                            send you a fresh <span class="month"></span> supply
                            of the <span class="name"></span> beginning in 28
                            days and every <span class="month"></span>
                            thereafter for just $<span class="amount"></span>
                            (free shipping), charged to the card you provide
                            today. You may cancel anytime by emailing
                            <a class="font-semibold" href="mailto:<?= Yii::$app->params['EmailAddress'] ?>"><?= Yii::$app->params['EmailAddress'] ?></a>
                            or calling
                            <a class="font-semibold" href="tel:<?= Yii::$app->params['PhoneNumber'] ?>"><?= Yii::$app->params['PhoneNumber'] ?></a>.
                            No future commitments, no hassles. Cancel any time.
                        </div>
                        <div class="py-2.5 text-center rounded-md border border-[#9E9E9E] text-[#9E9E9E] tracking-tight text-[9px] mt-10">
                            † Disclaimer: These statements have not been evaluated by the Food and Drug Administration. <br class="hidden md:inline-block">
                            These products are not intended to diagnose, treat, cure or prevent any disease. Product  <br class="hidden md:inline-block"> results may vary from person to person
                        </div>
                    </div>

                </div>

                </div>
            <div id="shipping_price" class="hidden">0</div>
            <?php ActiveForm::end(); ?>
        </div>
        <!--- /Middle -->
    </main>




<?php

echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(Url::to(['/js/cleave.js']),
    ['depends' => 'yii\web\JqueryAsset']);
$this->registerJsFile(Url::to(['/js/order.js']),
    ['depends' => 'yii\web\JqueryAsset']);
$this->registerJs(<<<JS
$(document).ready(function(){
  var order_form = $('#make-order');

  make_order("#make-order", "#button_complete_order", '/order/make-order');
  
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
    $('#terms_text .amount').text(total.toFixed(2));
  });

  // Select First Option by default
  $('input[name="product_id"]').eq(1).trigger('click');
  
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