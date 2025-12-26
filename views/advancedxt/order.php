<?php
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = Yii::$app->params['SiteName'];
$this->params['meta_description'] = '';
$this->params['meta_keywords'] = '';
$this->params['meta_canonical'] = NULL;
$this->params['asset'] = 'app\assets\AdvancedxtAsset';
$this->params['layout'] = 'advancedxt';
$this->params['data'] = [
    'body_class'  => '',
    'header_class'  => 'ml-0',
    'show_mobile'  => true,
];
$base_url = Yii::$app->urlManager->baseUrl;
$image_path = $base_url.'/images/advancedxt';
$next_page = '/penaril/upsell';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$lead = $_SESSION['lead-gen'] ?? null;
?>
<main x-data="{
    sectionShown: 'verify',
  }" class="font-roboto text-[#262626] relative">
  <!-- Section 1 -->
  <section x-data="{
    verifyCurrentItem: 1,
    verifyShowText: false,
    verifyShowButton: false,
    verifyListItems: [
      'Address verified', 
      'No existing orders confirmed',
      'Eligible for FREE 2-day Rushed Shipping',
    ],
    showNextItem() {
      if(this.verifyCurrentItem < this.verifyListItems.length) {
        this.verifyCurrentItem++;
      }

      if(this.verifyCurrentItem === this.verifyListItems.length) {
        setTimeout(() => {
          this.verifyShowText = true;

          setTimeout(() => {
            this.verifyShowButton = true;
          }, 1500);
        }, 1500);
      }
    },
    animateListNow() {
      setInterval(() => {
        this.showNextItem();
      }, 1500);
    },
    // Countdown Timer
    totalSeconds: 600, // 10 minutes = 600 seconds
    timer: null,
    formattedTime() {
      const minutes = Math.floor(this.totalSeconds / 60);
      const seconds = this.totalSeconds % 60;
      return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    },
    start() {
      if (this.timer) clearInterval(this.timer);
      this.timer = setInterval(() => {
        if (this.totalSeconds > 0) {
          this.totalSeconds--;
        } else {
          clearInterval(this.timer);
        }
      }, 1000);
    },
  }" x-show="sectionShown == 'verify'" x-cloak x-transition.opacity:enter.duration.500ms x-intersect="animateListNow()" class="pt-[30px] pb-[60px]">
    <div class="container max-w-[442px]">
      <div class="min-h-[350px]">
        <picture class="w-[100px] block mx-auto max-w-full">
          <img src="/images/advancedxt/order/pill-animation.gif" alt="">
        </picture>
        <ul class=" space-y-[10px] *:flex *:items-start  *:md:items-center *:gap-[10px] leading-tight mb-[30px] text-[18px]">
          <template x-for="(item, index) in verifyListItems" :key="index">
            <li x-data="{ status: false }" x-show="index < verifyCurrentItem" x-cloak x-transition:enter.opacity.duration.500ms>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12C3 14.3869 3.94821 16.6761 5.63604 18.364C7.32387 20.0518 9.61305 21 12 21ZM11.768 15.64L16.768 9.64L15.232 8.36L10.932 13.519L8.707 11.293L7.293 12.707L10.293 15.707L11.067 16.481L11.768 15.64Z" fill="#3CB77E"/>
                </svg>
              </span>
              <span  x-text="item"></span>
            </li>
          </template>
        </ul>
        <h3 x-show="verifyShowText" x-cloak x-transition:enter.opacity.duration.500ms class="mb-[30px] font-[600]">Order within the next 10 minutes and claim Exclusive, LIMITED-TIME OFFER PLUS Free 2-day Rushed Shipping</h3>
        <div x-show="verifyShowButton" x-cloak x-transition:enter.opacity.duration.500ms  x-intersect="start()">
          <div class="flex justify-center w-[200px] mx-auto max-w-full rounded-[5px] leading-none font-['Anton'] bg-[linear-gradient(53deg,#262626_49.88%,#8C8C8C_148.68%)] text-[60px] font-[300] text-white p-[10px] tracking-[4px] mb-[40px]">
            <span x-text="formattedTime"></span>
          </div>
          <button type="button" class="button-next block w-full rounded-[10px] px-[10px] py-[12px] text-[18px] font-[600] leading-tight bg-[#CD0101] text-white mx-auto cursor-pointer hover:bg-[#ab0505] transition-all ease-in-out" @click="sectionShown='order'">SECURE MY ORDER</button>
        </div>
      </div>
    </div>
  </section>
  <!-- Section 2 -->
  <section x-show="sectionShown == 'order'" x-cloak x-transition.opacity:enter.duration.500ms class=" " style="display:none;">
    <?php $form = ActiveForm::begin([
        'id' => 'form_order',
        'enableAjaxValidation' => TRUE,
        'options' => ['class' => ''],
        'fieldConfig' => [
          'template' => "{label}\n{input}\n{error}",
          'labelOptions' => ['class' => 'hidden'],
          'inputOptions' => [
            'class' => '!text-[14px] block w-full rounded-[5px] border-[1px] border-[#B8B8B8] bg-white px-[10px] py-[7px] outline-none focus:border-[#38BDF8] group-[.has-error]:border-red-600 group-[.has-success]:border-green-600'
          ],
          'options' => [
            'class' => 'group relative'
          ],
          'errorOptions' => ['class' => 'absolute text-xs text-red-600 w-full pt-1']
        ]
      ]);
    ?>
      <?= $form->field($model, 'keyword')->hiddenInput(['value' => ($_GET['keyword']) ?? ''])->label(FALSE) ?>
      <?= $form->field($model, 'adgroupid')->hiddenInput(['value' => ($_GET['adgroupid']) ?? ''])->label(FALSE) ?>
      <?= $form->field($model, 'utm_campaign')->hiddenInput(['value' => ($_GET['utm_campaign']) ?? ''])->label(FALSE) ?>
      <?= $form->field($model, 'utm_content')->hiddenInput(['value' => (isset($_GET['utm_content'])) ? $_GET['utm_content'].'_AXT_ORDER' : 'AXT_ORDER'])->label(FALSE) ?>
      <?= $form->field($model, 'page')->hiddenInput(['value' => '/order'])->label(FALSE) ?>

      <input type="hidden" name="next_page" value="<?= $next_page ?>">
      
      <div class="py-[50px]">
        <div class="max-w-[430px] mx-auto">
          <ul class="mb-5 md:mb-[40px] text-[16px] lg:text-[18px] flex justify-center gap-[10px]">
            <li class="flex items-center justify-between gap-[10px]  font-[600] leading-none">
              <a href="<?=$base_url;?>/advancedxt/treatment" class="">Your Treatment</a>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1569 12.711L4.49994 18.368L3.08594 16.954L8.03594 12.004L3.08594 7.054L4.49994 5.64L10.1569 11.297C10.3444 11.4845 10.4497 11.7388 10.4497 12.004C10.4497 12.2692 10.3444 12.5235 10.1569 12.711Z" fill="#262626"/>
                </svg>
              </span>
            </li>
            <li class="flex items-center justify-between gap-[10px]  font-[600] leading-none">
              <a href="<?=$base_url;?>/advancedxt/info" class="">Your Info</a>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1569 12.711L4.49994 18.368L3.08594 16.954L8.03594 12.004L3.08594 7.054L4.49994 5.64L10.1569 11.297C10.3444 11.4845 10.4497 11.7388 10.4497 12.004C10.4497 12.2692 10.3444 12.5235 10.1569 12.711Z" fill="#262626"/>
                </svg>
              </span>
            </li>
            <li class="flex items-center justify-between gap-[10px]  font-[600] leading-none">
              <a href="<?=$base_url;?>/advancedxt/info" class="">Your Order</a>
            </li>
          </ul>
        </div>
          <div class="max-w-[390px] md:max-w-[720px] mx-auto text-base md:text-sm text-[#262626]">
              <div class="text-center font-bold text-2xl text-[#1F1F1F] mb-5 pt-10 md:pt-0">
                  COMPLETE YOUR ORDER BELOW
              </div>
              <div class="md:text-center">
                  Penaril is the ONLY supplement that has <b>22 powerful natural ingredients,</b> all designed to give you <b>BIGGER, HARDER, FULLER</b> erections, boost your sex-drive and turn you into a beast in the bedroom.
              </div>
              <div class="my-5 md:text-center">
                  It is the most superior product for men's sexual performance on the market
              </div>
              <div class="md:text-center">
                  And ONLY Sold directly and discreetly from our labs to YOU, for the only true way to deliver optimal results.
              </div>
              <div class="mt-5 md:text-center font-semibold">
                  (Penaril is ALWAYS fresh, and isn't sitting in an amazon warehouse for months upon months)
              </div>
              <div class="flex justify-center items-center gap-x-7 mt-5 md:mt-14 mb-16">
                  <div>
                      <img src="/images/advancedxt/order/seal1.png" alt="">
                  </div>
                  <div>
                      <img src="/images/advancedxt/order/seal2.png" alt="">
                  </div>
              </div>
              <div class="text-center text-2xl font-bold text-[#1F1F1F]">
                  SELECT AN OPTION BELOW
              </div>
              <div class="text-center font-bold text-[30px] text-[#F00] mt-5">
                  Want the BEST Results?
              </div>
              <div class="text-center font-bold text-[#1F1F1F] text-xl">
                  92% of men choose Ultimate
              </div>
              <div class="h-px bg-[#CACACA] max-w-[390px] mx-auto my-5"></div>
              <div class="text-center text-2xl text-[#F00] font-bold">
                  Choose Ultimate and pay as low as
              </div>
              <div class="text-center text-2xl font-bold text-[#F00]">
                  $31/ per bottle!
              </div>
              <div class="mt-5 mb-7 text-center text-sm font-medium">
                  **Save Big When You Buy from the <span class="text-[#F00]">ONLY</span> Official Website for <br class="hidden md:inline-block"> Penaril Supplements
              </div>
          </div>

          <div class="max-w-[430px] mx-auto">
          <div class="grid gap-[20px]">
            <?php
              $default_product = 'product3';
              $product_options = [
                'product1' => [
                  'product_id' => 'advancedxt_elite_1_month',
                  'days' => 30,
                  'days2' => 21,
                  'days3' => 28,
                  'month' => 1, 'month_text' => 'one-month',
                  'list_price' => 130, 
                  'save_price' => 50, 
                  'bottle_price' => 79.95, 
                  'sub_name' => '1 Month Elite',
                  'description' => 'Penaril',
                ],
                'product2' => [
                  'product_id' => 'advancedxt_ultimate_1_month',
                  'days' => 30,
                  'days2' => 21,
                  'days3' => 28,
                  'month' => 1, 'month_text' => 'one-month',
                  'list_price' => 310, 
                  'save_price' => 170, 
                  'bottle_price' => 46.65, 
                  'sub_name' => '1 Month Ultimate',
                  'description' => 'Penaril, Penaril Ultra, Penaril Prime',
                ],
                'product3' => [
                  'product_id' => 'advancedxt_ultimate_3_month',
                  'days' => 90,
                  'days2' => 77,
                  'days3' => 77,
                  'month' => 3, 'month_text' => 'three-month',
                  'list_price' => 930, 
                  'save_price' => 650, 
                  'bottle_price' => 31.00, 
                  'sub_name' => '3 Month Ultimate',
                  'description' => '3x Penaril, 3x Penaril Ultra, 3x Penaril Prime',
                ],
              ];
            ?>
            <?php foreach ($product_options as $key => $other) :
              $product = Yii::$app->params[$other['product_id']];
            ?>
              <?php if($key == 'product3'): ?>
                <div class="text-center ">
                  <div class="flex items-center justify-center mb-[5px] gap-x-[10px]">
                    <div class="size-[25px]">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                        <path d="M12 19.7884L19.416 24.5L17.448 15.62L24 9.64526L15.372 8.8621L12 0.5L8.628 8.8621L0 9.64526L6.54 15.62L4.584 24.5L12 19.7884Z" fill="#FF0000"/>
                      </svg>
                    </div>
                    <h4 class="text-[40px] md:text-[30px] text-[#f00000] font-semibold leading-none pt-[2px]">Limited Time Offer</h4>
                    <div class="size-[25px]">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                        <path d="M12 19.7884L19.416 24.5L17.448 15.62L24 9.64526L15.372 8.8621L12 0.5L8.628 8.8621L0 9.64526L6.54 15.62L4.584 24.5L12 19.7884Z" fill="#FF0000"/>
                      </svg>
                    </div>
                  </div>
                  <p class="font-medium text-[18px]">Buy 2 Months Get 1 Free</p>
                </div>
              <?php endif; ?>
              <div class="relative">
                <label for="<?= $key; ?>" class="block w-full relative cursor-pointer">
                  <input type="radio" name="product_id" 
                    data-pp="<?= $product['pp_code'] ?>" 
                    data-amount="<?= $product['amount'] ?>"
                    data-product_thumb="<?= $image_path; ?>/order/<?= $key; ?>-thumb.png"
                    data-name="<?= $product['name'] ?>"
                    data-product_name="<?= $other['sub_name'] ?>" 
                    data-product_description="<?= $other['description'] ?>" 
                    data-days="<?= $other['days'] ?>" 
                    data-days2="<?= $other['days2'] ?>"
                    data-days3="<?= $other['days3'] ?>"
                    data-month="<?= $other['month'] ?>"
                    data-month_text="<?= $other['month_text'] ?>" 
                    data-list_price="<?= $other['list_price'] ?>" 
                    data-save_price="<?= $other['save_price'] ?>" 
                    data-bottle_price="<?= $other['bottle_price'] ?>"
                    value="<?= $other['product_id']; ?>" 
                    id="<?= $key; ?>" class="peer absolute left-[-9999px]">
                  <picture class="block w-full text-center peer-checked:hidden">
                    <img src="<?= $image_path; ?>/order/<?= $key; ?>-default.webp" class="inline-block max-w-full" alt="">
                  </picture>
                  <picture class="hidden w-full text-center peer-checked:block">
                    <img src="<?= $image_path; ?>/order/<?= $key; ?>-active.webp" class="inline-block max-w-full" alt="">
                  </picture>
                </label>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class=" border-t border-[#262626]">
        <div class="grid lg:grid-cols-2">
          <div class="py-[30px] px-[20px] lg:p-[30px] xl:p-[50px]">
            <div id="order_container" class="max-w-[600px] mx-auto lg:mx-0 lg:ms-auto">
              <h3 class="mb-[20px] text-[20px] text-[#262626] font-[600]">Contact Information</h3>
              <div class="mb-[30px] grid grid-cols-2 gap-[22px]">
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'firstName', ['inputOptions' => ['placeholder' => 'First Name', 'value' => $lead['firstName'] ?? '']])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'lastName', ['inputOptions' => ['placeholder' => 'Last Name', 'value' => $lead['lastName'] ?? '']])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'email', ['inputOptions' => ['placeholder' => 'Email Address', 'value' => $lead['email'] ?? '']])->textInput()->input('email', ['maxlength' => true])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'phone', ['inputOptions' => ['placeholder' => 'Phone', 'value' => $lead['phone'] ?? '']])->textInput()->input('tel', ['maxlength' => true])->label(false); ?>
                </div>
              </div>
              <h3 class="mb-[20px] text-[20px] text-[#262626] font-[600]">Shipping Information</h3>
              <div class="mb-[30px] grid grid-cols-2 gap-[22px]">
                <div class="col-span-2">
                  <?= $form->field($model, 'shippingAddress1', ['inputOptions' => ['placeholder' => 'Address', 'value' => $lead['shippingAddress1'] ?? '']])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'shippingCity', ['inputOptions' => ['placeholder' => 'City', 'value' => $lead['shippingCity'] ?? '']])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'shippingZip', ['inputOptions' => ['placeholder' => 'Zip', 'value' => $lead['shippingZip'] ?? '']])->textInput()->input('tel', ['maxlength' => true])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'shippingCountry')->dropDownList($model->getCountries(),['onchange' => 'getState(this.value, "[name=\'LeadGenForm[shippingState]\']")', 'options' => [$lead['shippingCountry'] ?? '' => ['Selected'=>'selected']]])->label(false); ?>
                </div>
                <div class="col-span-2 lg:col-span-1">
                  <?= $form->field($model, 'shippingState')->dropDownList($model->getStates(), ['prompt' => 'Select State/Province', 'options' => [$lead['shippingState'] ?? '' => ['Selected'=>'selected']]])->label(false); ?>
                </div>
              </div>
              <h3 class="mb-[5px] text-[20px] text-[#262626] font-[600]">Secure Checkout</h3>
              <p class="mb-[20px] text-[16px] text-[#b4b3b3]">All transaction are secure and encrypted</p>
              <div class="bg-[#FAFAFA] mb-[30px]">
                <input type="hidden" name="OrderForm[payment_processor]" value="credit_card">
                <input type="hidden" name="OrderForm[creditCardType]" id="cc_type">
                <div class="rounded-[5px] border-[#1873B0] border bg-[#F2F7FF] flex justify-between px-[20px] py-[10px]">
                  <div class="flex items-center gap-[10px] text-[15px] ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
                      <circle cx="4.5" cy="4.5" r="4.5" fill="#1873B0"/>
                    </svg>
                    <span>Credit Card</span>
                  </div>
                  <span><img src="<?= $image_path; ?>/cc.png" class="inline-block max-w-full" alt=""></span>
                </div>
                <div class="p-[20px]">
                  <div class=" grid grid-cols-4 gap-[22px]">
                    <div class="col-span-4">
                      <?= $form->field($model, 'cardNumber', ['inputOptions' => ['placeholder' => 'Card Number'], 'options' => ['class' => 'cc_field relative']])->input('tel', ['maxlength' => TRUE])->label(false); ?>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <?= $form->field($model, 'fields_expmonth', ['options' => ['class' => 'cc_field relative']])->dropDownList($model->getMonths(), ['prompt' => ['text' => 'Month', 'options' => ['disabled' => TRUE, 'selected' => TRUE]],'onchange' => '$("[name=\'OrderForm[fields_expyear]\']").blur();'])->label(false) ?>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <?= $form->field($model, 'fields_expyear', ['options' => ['class' => 'cc_field relative']])->dropDownList($model->getYears(),['prompt' => ['text' => 'Year', 'options' => ['disabled' => TRUE, 'selected' => TRUE]],'onchange' => '$("[name=\'OrderForm[fields_expmonth]\']").blur();'])->label(false);  ?>
                    </div>
                    <div class="col-span-4 md:col-span-2">
                      <?= $form->field($model, 'cvv', ['inputOptions' => ['placeholder' => 'CVV'], 'options' => ['class' => 'cc_field relative']])->textInput()->input('tel', ['maxlength' => TRUE])->label(false);  ?>
                    </div>
                  </div>
                </div>
              </div>
              <button id="submit_form_order" type="submit"  class="button-next block w-full max-w-[370px] rounded-[10px] px-[10px] py-[12px] text-[18px] font-[600] leading-tight bg-[#CD0101] text-white mx-auto cursor-pointer hover:bg-[#ab0505] transition-all ease-in-out" @click="sectionShown='order'">SUBMIT ORDER</button>
            </div>
          </div>
          <div class="bg-[#F5F5F5] py-[30px] px-[20px] lg:p-[30px] xl:p-[50px]">
            <div id="order_summary" class="max-w-[600px] mx-auto lg:mx-0">
              <div class="mb-[20px] text-[#5D5D5D]">
                <div class="grid grid-cols-2 gap-y-[8px]">
                  <div class="col-span-2 text-[18px] lg:text-[20px] font-[600] text-[#262626] lg:mb-[10px]">Order Summary</div>
                  <div class="col-span-2 hidden lg:flex items-center gap-[20px] pb-[5px]">
                    <picture class="flex-[0_0_178px]">
                      <img src="" id="product_thumb" class="inline-block max-w-full" alt="">
                    </picture>
                    <div class="flex-grow grid grid-cols-2">
                      <div class="">
                        <h4 class="text-[18px] font-[600] mb-[5px] text-[#262626]" id="product_name"></h4>
                        <p class="text-[#5D5D5D]" id="product_description">e</p>
                      </div>
                      <div class="text-end text-[18px] font-[600] text-[#262626]">$<span id="bottle_price"></span> / Bottle</div>
                    </div>
                  </div>
                  <div class="border-t border-[#5D5D5D] col-span-2 hidden lg:block"></div>
                  <div class="text-start">Subtotal</div>
                  <div class="text-end">$<span id="list_price"></span></div>
                  <div class="text-start">Discount</div>
                  <div class="text-end">$<span id="save_price"></span></div>
                  <div class="text-start">Shipping</div>
                  <div class="text-end">Free</div>
                  <div class="border-t border-[#5D5D5D] col-span-2"></div>
                  <div class="text-start text-[18px] lg:text-[20px] font-[600] text-[#0E7042]">Total</div>
                  <div class="text-end text-[18px] lg:text-[20px] font-[600] text-[#0E7042]">$<span id="total_amount"></span></div>
                </div>
              </div>
              <p class="text-[12px] lg:text-[14px] mb-[20px]" id="terms_text">Subscription Terms and Conditions: For your convenience and to maximize your results you will be enrolled in our auto ship program and in <span class="days2"></span> days of placing your order we will automatically send you a fresh <span class="month"></span> supply of the <span class="name"></span> beginning in <span class="days3"></span> days and every <span class="month"></span> thereafter for just $<span class="amount"></span> (free shipping), charged to the card you provide today. You may cancel anytime by emailing <a href="mailto:<?= Yii::$app->params['EmailAddress'] ?>" class=""><?= Yii::$app->params['EmailAddress'] ?></a> or calling <a href="tel:<?= Yii::$app->params['PhoneNumber'] ?>" class=""><?= Yii::$app->params['PhoneNumber'] ?></a>. No future commitments, no hassles. Cancel any time.</p>

              <?= $form->field($model, 'terms', ['errorOptions' => ['class' => 'hidden'], 'options' => ['id' => 'terms_check', 'class'=> 'mb-[20px] relative cursor-pointer group']])->checkbox([
                'checked' => TRUE,
                'class' => 'size-[16px] absolute left-0 top-[2px]',
                'label' => '<span class="block ps-[25px] text-[12px] group-[.has-error]:text-red-600">By clicking submit order, you agree to the <a class="underline font-semibold" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>',
                'labelOptions' => ['class' => 'relative block w-full cursor-pointer'],
              ]); ?>
              <div class="text-[#9E9E9E] rounded-[5px] border border-[#9E9E9E] p-[10px]">
                <p class="text-[10px] lg:text-[11px] leading-tight">† Disclaimer: These statements have not been evaluated by the Food and Drug Administration. These products are not intended to diagnose, treat, cure or prevent any disease. Product results may vary from person to person</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="shipping_price" class="hidden">0</div>
    <?php ActiveForm::end(); ?>
  </section>
</main>
<?php
echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(Url::to(['/js/order.js']), ['depends' => 'yii\web\JqueryAsset']);
$this->registerJsFile(Url::to(['/js/cleave.js']), ['depends' => 'yii\web\JqueryAsset']);
$this->registerJs(<<<JS
$(document).ready(function(){
  var order_form = $('#form_order');

  make_order('#form_order', '#submit_form_order', '/order/make-order', 'no-message');

  // Order Options Event
  $(document).on('change', 'input[name="product_id"]', function(){
    var amount = parseFloat($(this).data('amount'));
    var list_price = $(this).data('list_price');
    var save_price = $(this).data('save_price');
    var bottle_price = $(this).data('bottle_price');
    var product_thumb = $(this).data('product_thumb');
    var product_name = $(this).data('product_name');
    var product_description = $(this).data('product_description');
    var month = $(this).data('month');
    var days2 = $(this).data('days2');
    var days3 = $(this).data('days3');
    var month_text = $(this).data('month_text');

    $('#order_summary #product_thumb').attr('src', product_thumb);
    $('#order_summary #product_name').text(product_name);
    $('#order_summary #product_description').text(product_description);

    $('#order_summary #list_price').text(list_price.toFixed(2));
    $('#order_summary #save_price').text(save_price.toFixed(2));
    $('#order_summary #bottle_price').text(bottle_price.toFixed(2));
    $('#order_summary #total_amount').text(amount.toFixed(2));

    $('#terms_text .month').text(month_text);
    $('#terms_text .days2').text(days2);
    $('#terms_text .days3').text(days3);
    $('#terms_text .name').text(product_name);
    $('#terms_text .amount').text(amount.toFixed(2));
  });

  // Select First Option by default
  $('input[name="product_id"]:last').trigger('click');

  // Hide Step 2 by default
  $('#order_step_two, #order_footer').hide();

  $('#submit_order_step1').on('click', function(e){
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
        $('#order_step_two, #order_footer').show();

        $('html,body').animate({
          scrollTop: $('#order_step_two').offset().top
        }, 200);
      });
    }

    return;
  });

  // Format Phone
  (() => {
    new Cleave('#orderform-phone', {
      delimiters: ['(', ') ', '-'],
      blocks: [0, 3, 3, 4],
      numericOnly: true,
      onValueChanged: function(e) {
          window.setTimeout(function() {
              document.querySelector('#orderform-phone').dispatchEvent(new Event('input'));
          }, 150);
      }
    });
  })();

  // Format Credit Card
  var cleave = new Cleave('#orderform-cardnumber', {
    delimiter: '',
    creditCard: true,
    onCreditCardTypeChanged: function (type) {
      type = type.split("15")[0];
      $('#cc_type').val('');
      //$('#cc_container ul.cc-list li').removeClass('active');

      if (type != 'unknown' && type != 'uatp' && type != 'maestro') {
        $('#cc_type').val(type);
        //$('#cc_container ul.cc-list li.'+ type).addClass('active');
      }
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