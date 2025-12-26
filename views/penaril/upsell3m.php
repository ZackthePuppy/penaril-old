<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order | Penaril';

$next_page = '/penaril/thankyou';

?>
    <style>
        footer{
            display:none;
        }

        .phone-box{
            display: none;
        }
    </style>

    <div class="font-poppins text-[#212529]">
        <div class="container py-10">
            <img src="/images/upsell/offer_banner.png" class="mx-auto" alt="">
        </div>
        <div class="container  pb-16 md:text-center">

            <div class="pb-12">
                <div class="text-[16px] md:text-[26px]">
                    *The first 100 customers everyday
                </div>
                <div class=" font-semibold  text-[19px] md:text-[34px]">
                    Do you want boosted results?
                </div>
            </div>
            <div class="text-[19px] md:text-[35px]">
                Double the results, in half the time with
            </div>
            <div class=" font-semibold font-rift text-[30px] md:text-[53px]  md:mt-3">
                Penaril BOOST
            </div>
        </div>
        <div class="bg-[#EBEBEB]">
            <div class="container py-6">
                <div class="grid  md:grid-cols-2 place-items-center">
                    <div class="py-5">
                        <div class="font-bold md:text-[34px]">
                            Why include Penaril BOOST?
                        </div>
                        <div class="pt-3 pb-10">
                            For Penaril or the Maximum Strength Package to be
                            most effective the body must increase vasodilation,
                            blood flow and nutrient delivery for complete
                            Enlargement benefits including PEAK Erection Size.
                        </div>
                        <div class="font-bold md:text-[22px] pb-3">
                            By including Penaril Boost you can expect:
                        </div>

                        <div class="pb-10">
                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Erection Boosting Technology</span>
                            </div>
                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Increase blood flow & vasodilation</span>
                            </div>

                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">1600mg power-packed formula</span>
                            </div>
                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Improved stamina, endurance and performance</span>
                            </div>
                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Faster recovery and decreased down-time</span>
                            </div>
                            <div class="flex align-center mb-2.5 md:mb-5">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Maximize peak erection size</span>
                            </div>
                            <div class="flex align-center">
                                <img src="/images/upsell/check.png"
                                     class="size-4"
                                     alt="">
                                <span class="ml-3 text-sm md:text-[18px] font-semibold">Fuller, Harder & Longer Lasting Erections</span>
                            </div>
                        </div>
                        <div class="font-bold text-[22px]">
                            Key Ingredients:
                        </div>
                        <div class="text-[#5C757D] text-lg mt-3 md:mt-0">
                            L-Arginine • AKG – AIC – OKG – GKG
                        </div>
                    </div>
                    <div class="mt-8 md:mt-0 ">
                        <img src="/images/upsell/upsell_3bottle.png"
                             class="mx-auto"
                             alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[#212121]">
            <div class="container py-24">
                <img src="/images/upsell/chart_2.png" class="mx-auto" alt="">
            </div>
        </div>
        <div class="bg-[#F3F3F3] py-12">
            <div class="container  grid md:grid-cols-12 max-w-[940px]">
                <div class="font-semibold text-[30px] md:text-[52px] col-span-6 tracking-tight leading-[1.1] mb-6 text-center md:text-left">
                    Add<br class="hidden md:inline-block"> Penaril BOOST<br> to
                    Your Order
                </div>

                <div class="col-span-6 flex flex-col justify-between my-3 md:-ml-10">
                    <div class="flex align-center mb-4">
                        <img src="/images/upsell/check.png"
                             class="size-4"
                             alt="">
                        <span class="font-semibold text-sm md:font-lg ms-3">Accelerated Penis Growth Results</span>
                    </div>
                    <div class="flex align-center mb-4">
                        <img src="/images/upsell/check.png"
                             class="size-4"
                             alt="">
                        <span class="font-semibold text-sm md:font-lg ms-3">Harder, Longer-Lasting Erections</span>
                    </div>
                    <div class="flex align-center mb-4">
                        <img src="/images/upsell/check.png"
                             class="size-4"
                             alt="">
                        <span class="font-semibold text-sm md:font-lg ms-3">ZERO RISK, 90-day money-back guarantee</span>
                    </div>
                    <div class="flex align-center mb-4">
                        <img src="/images/upsell/check.png"
                             class="size-4"
                             alt="">
                        <span class="font-semibold text-sm md:font-lg ms-3">9 out of 10 customers add Penaril Boost to their order</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container pt-12">

            <div class="text-center font-semibold text-[20px] md:text-[30px] leading-[1.6] mb-8 max-w-[800px] mx-auto">
                Penaril Boost is normally $99.95, <br>
                Get <span class="text-red-700">2 Bottles Free</span> when you add to your order today
            </div>
        </div>
    </div>
    <div class="upsell_page pb-14">
    <div>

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
            ->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'] : 'penaril_upsell3m'])
            ->label(FALSE) ?>

        <input type="hidden" name="next_page" value="<?= $next_page ?>">
        <div class="order-option-selection">
            <div class="container">

                <div class="order-option-selection-bottom  -mx-4 md:mx-0">

                    <div class="option-selection">
                        <?php
                        $product_1 = Yii::$app->params['penaril_boost_3_month'];

                        ?>
                        <div class="max-w-[800px] md:mx-auto grid md:px-4 gap-3 items-end"
                             role="group"
                             aria-label="Basic radio toggle button group">
                            <div class="mx-auto mb-10">
                                <input type="radio"
                                       name="product_id"
                                       class="btn-check"
                                       autocomplete="off"
                                       data-amount="<?= $product_1['amount'] ?>"
                                       data-name="<?= $product_1['name'] ?>"
                                       value="penaril_boost_3_month"
                                       id="product_1">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_1">
                                    <img src="/images/upsell/3_months_supply.png"
                                         alt="">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="order-form-section pb-10 md:pb-20">
            <div class="container max-w-[780px] mx-auto">
                <div class="text-center text-[28px] md:text-[36px] font-semibold tracking-tight uppercase pt-10 pb-10">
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

            <div class="order-form-box"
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
                            ['class' => 'cc_field cursor-pointer  bg-gradient-to-b from-[#80ec88] via-[#00c504] to-[#20ce25] rounded-xl text-white font-semibold max-w-[730px] w-full block mx-auto text-[30px] md:text-[60px] shadow-[4px_6px_23px_0_rgba(21,200,157,0.49)] border-2 border-[#00ae00] uppercase mb-16 font-rift',
                                'id'    => 'button_complete_order']) ?>
                        <div id="paypal_button_container"
                             class="pp_field"
                             style="display: none;"></div>
                    </div>
                    <div class="my-6 bg-[#212121] text-white max-w-[730px] md:px-10 mx-auto text-center py-4">
                        <?= $form->field($model,
                            'terms',
                            ['options' => ['id'    => 'terms_check', ]])
                            ->checkbox(['checked' => TRUE,
                                'labelOptions'=>['class'=>'cursor-pointer inline-flex md:text-left '],
                                'label' => '<span class="ms-1">Click the checkbox to agree to the <a class="font-semibold text-[#007BFF] underline" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>'
                            ]) ?>
                        <span class="text-[24px]">Yes, I want to accelerate my<br class="md:hidden"> results for $99.95</span>
                    </div>



                    <div class="max-w-[650px] mx-auto text-black text-[10px] mt-5 leading-6"
                         id="terms_text">Subscription Terms and Conditions: For your convenience and to maximize your results you will be enrolled in our auto ship program and in 72 days of placing your order we will automatically send you a fresh three-month supply of the Penaril Boost beginning in 72 days and every three-month thereafter for just $99.95 (free shipping), charged to the card you provide today. You may cancel anytime by emailing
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