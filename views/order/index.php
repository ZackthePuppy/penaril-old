<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order - NovaManix';

$next_page = '/order/upsell'

?>
    <main class="s3-order-page">

        <!--- Middle -->
        <div id="middle" class="w-100 d-block">

            <?php $form = ActiveForm::begin([

                                                'id'                   => 'make-order',
                                                'enableAjaxValidation' => TRUE,

                                                'options'     => [// e.g., a Tailwind utility class for spacing or background color
                                                                  'class' => 'space-y-6 bg-white p-6 rounded shadow'],
                                                'fieldConfig' => [// controls the default template for each input field
                                                                  'template'     => "{label}\n{input}\n{error}",

                                                                  // label options
                                                                  'labelOptions' => ['class' => 'block text-sm font-medium text-gray-700',],

                                                                  // input options
                                                                  'inputOptions' => [// for example, a common set of Tailwind classes for inputs
                                                                                     'class' => 'mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                            focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm'],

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
                     ->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'] : 's3-novamanix-order2'])
                     ->label(FALSE) ?>

            <input type="hidden" name="next_page" value="<?= $next_page ?>">
            <div class="order-option-selection w-100 d-block">
                <div class="container">

                    <div class="order-option-selection-bottom w-100 d-block">
                        <div class="title w-100 d-block text-center fw-medium">
                            Please select one option:
                        </div>
                        <div class="option-selection w-100 d-block">
                            <?php
                            $product_1 = Yii::$app->params['novamanix_elite_1_month'];
                            $product_2 = Yii::$app->params['novamanix_ultimate_1_month'];
                            $product_3 = Yii::$app->params['novamanix_ultimate_3_months'];
                            ?>
                            <div class="btn-group-vertical w-100"
                                 role="group"
                                 aria-label="Basic radio toggle button group">
                                <input type="radio"
                                       name="product_id"
                                       class="btn-check"
                                       autocomplete="off"
                                       data-pp="<?= $product_1['pp_code'] ?>"
                                       data-amount="<?= $product_1['amount'] ?>"
                                       data-name="<?= $product_1['name'] ?>"
                                       data-sub_name="Elite"
                                       data-products="NovaManix"
                                       data-product_thumb="/images/novamanix/order-bottle-1.png"
                                       data-month="1"
                                       data-month_text="one-month"
                                       data-normal_amount="119.95"
                                       data-save_amount="40"
                                       value="novamanix_elite_1_month"
                                       id="product_1">
                                <label class="btn btn-outline-primary"
                                       for="product_1">
                                    <img src="/images/novamanix/order2/nm_o2_entry_1_month.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/novamanix/order2/nm_o2_entry_1_month_selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>

                                <input type="radio"
                                       name="product_id"
                                       class="btn-check"
                                       autocomplete="off"
                                       data-pp="<?= $product_2['pp_code'] ?>"
                                       data-amount="<?= $product_2['amount'] ?>"
                                       data-name="<?= $product_2['name'] ?>"
                                       data-sub_name="PRO LEVEL"
                                       data-products="NovaManix<br>NovaTest XT"
                                       data-product_thumb="/images/novamanix/order-bottle-2.png"
                                       data-month="1"
                                       data-month_text="one-month"
                                       data-normal_amount="129.95"
                                       data-save_amount="40"
                                       value="novamanix_ultimate_1_month"
                                       id="product_2">
                                <label class="btn btn-outline-primary"
                                       for="product_2">
                                    <img src="/images/novamanix/order2/nm_o2_pro_1_month.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/novamanix/order2/nm_o2_pro_1_month_selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>

                                <input type="radio"
                                       name="product_id"
                                       class="btn-check"
                                       autocomplete="off"
                                       data-pp="<?= $product_3['pp_code'] ?>"
                                       data-amount="<?= $product_3['amount'] ?>"
                                       data-name="<?= $product_3['name'] ?>"
                                       data-sub_name="ULTIMATE LEVEL"
                                       data-products="NovaManix<br>NovaTest XT<br>NovaPrime XL"
                                       data-product_thumb="/images/novamanix/order-bottle-3.png"
                                       data-month="1"
                                       data-month_text="one-month"
                                       data-normal_amount="139.95"
                                       data-save_amount="40"
                                       value="novamanix_ultimate_3_months"
                                       id="product_3">
                                <label class="btn btn-outline-primary"
                                       for="product_3">
                                    <img src="/images/novamanix/order2/nm_o2_ultimate_1_month.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/novamanix/order2/nm_o2_ultimate_1_month_selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-form-section w-100 d-block">
                <div class="container">
                    <h3>START YOUR ORDER BELOW</h3>
                    <div class="order-form-box w-100 d-block"
                         id="order_step_one">
                        <div class="order-form-title w-100 d-block">
                            <span class="step-number"><span>Step 1:</span></span>
                            Input Your Shipping Information
                        </div>
                        <div class="order-form-data w-100 d-block">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'firstName',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']]) ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'lastName',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']]) ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'email',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']])
                                             ->textInput()
                                             ->input('email',
                                                     ['maxlength' => TRUE]) ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'phone',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']])
                                             ->textInput()
                                             ->input('tel',
                                                     ['maxlength' => TRUE]); ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'shippingAddress1',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']]); ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'shippingCity',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']]); ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'shippingZip',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block']])
                                             ->input('tel'); ?>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <?= $form->field($model,
                                                     'shippingCountry',
                                                     ['inputOptions' => ['class' => 'form-select'],
                                                      'options'      => ['class' => 'form-group w-100 d-block']])
                                             ->dropDownList($model->getCountries(),
                                                            ['onchange' => 'getState(this.value, "[name=\'OrderForm[shippingState]\']")']); ?>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <?= $form->field($model,
                                                     'shippingState',
                                                     ['inputOptions' => ['class' => 'form-select'],
                                                      'options'      => ['class' => 'form-group w-100 d-block']])
                                             ->dropDownList($model->getStates(),
                                                            ['prompt' => 'State']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btn-row w-100 d-block horizontal-center">
                        <button class="green-btn w-100 d-block fw-semibold text-center"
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
                    PAY WITH PAYPAL</span><span class="w-100 d-block"><img src="/images/novamanix/logo-paypal.png"
                                                                           alt=""
                                                                           class="img-fluid d-block m-auto"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-form-box w-100"
                         id="order_step_three"
                         style="display: none;">
                        <div class="order-form-title w-100 d-block">
                            <span class="step-number"><span>Step 3:</span></span>
                            Enter Credit Card Information
                        </div>
                        <div class="order-form-data w-100 d-block">
                            <input type="hidden"
                                   name="OrderForm[creditCardType]"
                                   id="cc_type">
                            <div class="row mb-5">
                                <div class="col-12" id="cc_container">
                                    <?= $form->field($model,
                                                     'cardNumber',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block cc_field']])
                                             ->input('tel',
                                                     ['maxlength' => TRUE]); ?>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <?= $form->field($model,
                                                     'fields_expmonth',
                                                     ['inputOptions' => ['class' => 'form-select'],
                                                      'options'      => ['class' => 'form-group w-100 d-block cc_field']])
                                             ->dropDownList($model->getMonths(),
                                                            ['prompt'   => ['text'    => 'Month',
                                                                            'options' => ['disabled' => TRUE,
                                                                                          'selected' => TRUE]],
                                                             'onchange' => '$("[name=\'OrderForm[fields_expyear]\']").blur();']); ?>
                                </div>
                                <div class="col-6 col-lg-3">
                                    <?= $form->field($model,
                                                     'fields_expyear',
                                                     ['inputOptions' => ['class' => 'form-select'],
                                                      'options'      => ['class' => 'form-group w-100 d-block cc_field']])
                                             ->dropDownList($model->getYears(),
                                                            ['prompt'   => ['text'    => 'Year',
                                                                            'options' => ['disabled' => TRUE,
                                                                                          'selected' => TRUE]],
                                                             'onchange' => '$("[name=\'OrderForm[fields_expmonth]\']").blur();']); ?>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <?= $form->field($model,
                                                     'cvv',
                                                     ['inputOptions' => ['placeholder' => ''],
                                                      'options'      => ['class' => 'form-group w-100 d-block cc_field mb-0']])
                                             ->textInput()
                                             ->input('tel',
                                                     ['maxlength' => TRUE]); ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="order-form-box w-100"
                         id="order_summary"
                         style="display: none;">
                        <div class="order-form-title-2 w-100 d-flex justify-content-between">
                            <div>Summary</div>
                            <div><span>Items</span></div>
                        </div>
                        <div class="order-form-data w-100 d-block">
                            <div class="summary-row w-100 d-flex flex-wrap flex-auto align-items-center">
                                <div class="summary-img d-block"><img src=""
                                                                      id="product_thumb"
                                                                      alt=""
                                                                      class="img-fluid d-block m-auto">
                                </div>
                                <div class="summary-data">
                                    <div class="summary-title fw-semibold"
                                         id="product_sub_name"></div>
                                    <p id="product_list"></p>
                                </div>
                                <div class="summary-price">
                                    $<span id="product_amount"></span></div>
                            </div>
                            <div class="summary-row w-100 d-flex flex-wrap flex-auto align-items-center">
                                <div class="summary-img d-block">
                                    <img src="/images/novamanix/icon-truck.png"
                                         alt=""
                                         class="img-fluid d-block m-auto"></div>
                                <div class="summary-data">
                                    <div class="summary-title fw-semibold">
                                        EXPRESS SHIPPING
                                    </div>
                                    <p>1-2 Day Shipping</p>
                                </div>
                                <div class="summary-price">FREE</div>
                            </div>
                            <div class="summary-total w-100 d-flex flex-wrap flex-auto">
                                <div class="total-row w-100 d-flex flex-wrap flex-auto justify-content-between fw-medium">
                                    <div>Shipping:</div>
                                    <div>$0.00</div>
                                </div>
                                <div class="total-row w-100 d-flex flex-wrap flex-auto justify-content-between fw-medium">
                                    <div>Tax:</div>
                                    <div>$0.00</div>
                                </div>
                                <div class="total-row-2 w-100 d-flex flex-wrap flex-auto justify-content-between fw-semibold">
                                    <div>Total:</div>
                                    <div>$<span id="total"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-form-box w-100"
                         id="order_footer"
                         style="display: none;">
                        <div class="btn-row w-100 d-block horizontal-center">
                            <?= \yii\bootstrap5\Html::submitButton('<span>Complete My Order!</span>',
                                                                   ['class' => 'cc_field green-btn w-100 fw-semibold text-center',
                                                                    'id'    => 'button_complete_order']) ?>
                            <div id="paypal_button_container"
                                 class="pp_field"
                                 style="display: none;"></div>
                        </div>

                        <?= $form->field($model,
                                         'terms',
                                         ['options' => ['id'    => 'terms_check',
                                                        'class' => 'checkbox-row w-100 d-block horizontal-center']])
                                 ->checkbox(['checked' => TRUE])
                                 ->label('<span class="ms-2">Click the checkbox to agree to the <a href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>') ?>

                        <div class="small-text w-100 d-block fw-medium"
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
                            <a href="mailto:<?= Yii::$app->params['EmailAddress'] ?>"><?= Yii::$app->params['EmailAddress'] ?></a>
                            or calling
                            <a href="tel:<?= Yii::$app->params['PhoneNumber'] ?>"><?= Yii::$app->params['PhoneNumber'] ?></a>.
                            No future commitments, no hassles. Cancel any time.
                        </div>
                    </div>

                    <div class="disclaimer-box w-100 d-block horizontal-center">
                        † Disclaimer: These statements have not been evaluated
                        by the Food and Drug Administration. These products are
                        not intended to diagnose, treat, cure or prevent any
                        disease. Product results may vary from person to person.
                    </div>
                </div>
            </div>
            <div id="shipping_price" class="d-none">0</div>
            <?php ActiveForm::end(); ?>
        </div>
        <!--- /Middle -->
    </main>
    <!-- Modal -->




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
    delimiter: '',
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
    var thumb = $(this).data('product_thumb');
    var sub_name = $(this).data('sub_name');
    var product_list = $(this).data('products');
    var month = $(this).data('month');
    var month_text = $(this).data('month_text');
    var total = amount;

    $('#order_summary #product_thumb').attr('src', thumb);
    $('#order_summary #product_sub_name').text(sub_name);
    $('#order_summary #product_list').html(product_list);
    $('#order_summary #product_amount').text(amount.toFixed(2));
    $('#order_summary #total').text(total.toFixed(2));

    $('#terms_text .month').text(month_text);
    $('#terms_text .name').text(sub_name);
    $('#terms_text .amount').text(total.toFixed(2));
  });

  // Select First Option by default
  $('input[name="product_id"]:first').trigger('click');
  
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
        $('#order_step_two, #order_summary, #order_step_three, #order_footer').show();
        $('html, body').animate({ scrollTop: $('#order_step_two').offset().top - 50 }, 200);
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