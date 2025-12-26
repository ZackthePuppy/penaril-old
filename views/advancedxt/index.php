<?php
use yii\helpers\Url;

$this->registerJsFile("//cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js",
        ['depends' => 'yii\web\JqueryAsset']);
$this->registerCssFile('//cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css', ['depends' => 'yii\web\JqueryAsset']);

$this->title = Yii::$app->params['SiteName'];
$this->params['meta_description'] = '';
$this->params['meta_keywords'] = '';
$this->params['meta_canonical'] = NULL;
$this->params['asset'] = 'app\assets\AdvancedxtAsset';
$this->params['layout'] = 'advancedxt';
$this->params['data'] = [
    'body_class'  => '',
    'header_class'  => 'ml-0',
];
$base_url = Yii::$app->urlManager->baseUrl;
$image_path = $base_url.'/images/advancedxt';

$dayOfWeek = date('N');

if ($dayOfWeek == 5) {
    // If today is Friday → show Monday (3 days ahead)
    $nextDate = strtotime('+3 days');
} else {
    // Otherwise → show next day
    $nextDate = strtotime('+1 day');
}

$this->registerJs(<<<JS

$(function () {
      var main = new Splide( '#main-slider', {
      type       : 'loop',
      perPage: 1,
      perMove: 1,
      arrows     : true,
      pagination : false,
      drag       : true, 
      autoplay   : true,
      interval   : 5000,
      breakpoints: {
            768: {
                    perPage    : 1,
            },
      },
    } ).mount();
});

JS

);
?>
<main class="font-roboto text-[#262626] relative">
  <div class="text-center bg-white lg:hidden fixed bottom-0 w-full z-50 shadow-[0_-3px_14px_0_rgba(0,0,0,0.25)] px-[20px] pt-7 pb-4">
    <a href="<?=$base_url;?>/advancedxt/treatment" class="pulse-btn py-[10px] px-[20px] uppercase block w-full max-w-[350px] bg-[#0E7042] hover:bg-[#3CB77E] text-[18px] lg:text-[20px] text-white transition-all ease-in-out mx-auto rounded-[5px] font-[500]">Rush My Order</a>
    <div class="flex items-center justify-center mt-5 text-[#262626]">
        <div>
            <img src="/images/advancedxt/truck.png" alt="">
        </div>
        <div class="font-semibold tracking-tight text-[12px] mx-2.5">
            Shipping by <?=date('F j', $nextDate)?> |
        </div>
        <div class="font-semibold tracking-tight text-[12px]">
            Stock Levels
        </div>
        <div class="mx-2.5 stock-levels">
            <ul>
                <li class="is-active"></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
            </ul>
        </div>
        <div class="text-[#B01212] font-semibold tracking-tight text-[12px]">
            LOW
        </div>
    </div>
  </div>
  <!-- Section 1 -->
  <section class="py-[50px] lg:pt-[100px] border-b border-[#262626]">
    <div class="container max-w-[1352px]">
      <div class="grid lg:grid-cols-2 lg:grid-rows-3 gap-[30px] max-w-[800px] mx-auto lg:max-w-full">
        <div class="">
          <div class="flex items-center justify-center lg:justify-start gap-[10px] mb-[10px]">
            <picture class="max-w-[91px] lg:flex-[0_0_91px]">
              <source srcset="<?=$image_path;?>/icons/stars2.webp" type="image/webp">
              <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/stars2.png" alt="" class="transition-transform duration-1000" width="91" height="26">
            </picture>
            <span class="text-[20px] font-[600]">Trusted by 86,000 Men</span>
          </div>
          <h1 class="text-[45px] lg:text-[60px] xl:text-[70px] font-['Anton'] font-[400] tracking-[1px] leading-[120%] text-center uppercase lg:text-start">GET BIGGER. HARDER. LONGER. WITH PENARIL</h1>
        </div>
        <div class="lg:row-span-3">
            <div id="main-slider" class="splide">
                <div class="splide__track">
                    <ul class="splide__list">
                        <li class="splide__slide">
                            <picture class="max-w-[630px] lg:flex-[0_0_630px] mx-auto">
                                <source srcset="<?=$image_path;?>/home/s1-slide3.webp" type="image/webp">
                                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s1-slide3.jpg" alt="" class="transition-transform duration-1000" width="630" height="600">
                            </picture>
                        </li>
                        <li class="splide__slide">
                            <picture class="max-w-[630px] lg:flex-[0_0_630px] mx-auto">
                                <source srcset="<?=$image_path;?>/home/s1-slide2.webp" type="image/webp">
                                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s1-slide2.png" alt="" class="transition-transform duration-1000" width="630" height="600">
                            </picture>
                        </li>
                        <li class="splide__slide">
                            <picture class="max-w-[630px] lg:flex-[0_0_630px] mx-auto">
                                <source srcset="<?=$image_path;?>/home/s1-slide1.webp" type="image/webp">
                                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s1-slide1.png" alt="" class="transition-transform duration-1000" width="630" height="600">
                            </picture>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="lg:row-span-2">
          <ul class="space-y-[10px] font-[600] text-[18px] lg:text-[20px] *:flex *:items-start  *:md:items-center *:gap-[10px] leading-tight mb-[30px]">
            <li>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                  <path d="M5.5 19.1704C5.5 19.4356 5.60536 19.69 5.79289 19.8775C5.98043 20.0651 6.23478 20.1704 6.5 20.1704H18.5C18.7652 20.1704 19.0196 20.0651 19.2071 19.8775C19.3946 19.69 19.5 19.4356 19.5 19.1704C19.5 18.9604 19.43 18.7604 19.32 18.6004L13.5 8.52041V4.17041H11.5V8.52041L5.68 18.6004C5.57 18.7604 5.5 18.9604 5.5 19.1704ZM6.5 22.1704C5.70435 22.1704 4.94129 21.8543 4.37868 21.2917C3.81607 20.7291 3.5 19.9661 3.5 19.1704C3.5 18.5704 3.68 18.0104 4 17.5404L9.5 7.98041V6.17041C9.23478 6.17041 8.98043 6.06505 8.79289 5.87752C8.60536 5.68998 8.5 5.43563 8.5 5.17041V4.17041C8.5 3.63998 8.71071 3.13127 9.08579 2.7562C9.46086 2.38112 9.96957 2.17041 10.5 2.17041H14.5C15.0304 2.17041 15.5391 2.38112 15.9142 2.7562C16.2893 3.13127 16.5 3.63998 16.5 4.17041V5.17041C16.5 5.43563 16.3946 5.68998 16.2071 5.87752C16.0196 6.06505 15.7652 6.17041 15.5 6.17041V7.98041L21 17.5404C21.32 18.0104 21.5 18.5704 21.5 19.1704C21.5 19.9661 21.1839 20.7291 20.6213 21.2917C20.0587 21.8543 19.2956 22.1704 18.5 22.1704H6.5ZM13.5 16.1704L14.84 14.8304L16.77 18.1704H8.23L10.89 13.5604L13.5 16.1704ZM13 12.1704C13.1326 12.1704 13.2598 12.2231 13.3536 12.3169C13.4473 12.4106 13.5 12.5378 13.5 12.6704C13.5 12.803 13.4473 12.9302 13.3536 13.024C13.2598 13.1177 13.1326 13.1704 13 13.1704C12.8674 13.1704 12.7402 13.1177 12.6464 13.024C12.5527 12.9302 12.5 12.803 12.5 12.6704C12.5 12.5378 12.5527 12.4106 12.6464 12.3169C12.7402 12.2231 12.8674 12.1704 13 12.1704Z" fill="black"/>
                </svg>
              </span>
              <span class="">Maximum Penis Enlargement Formula</span>
            </li>
            <li>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                  <path d="M6 15.6704C3.788 14.7874 2.5 12.6034 2.5 10.3454C2.5 7.41543 4.817 4.52043 6.443 2.85043C7.326 1.94243 8.673 1.94243 9.557 2.85043C10.049 3.35543 10.465 3.97243 11 4.66943" stroke="black" stroke-width="1.5" stroke-linecap="round"/>
                  <path d="M8.5 15.0964C8.5 11.5404 11.449 8.0264 13.519 5.9964C14.643 4.8954 16.357 4.8954 17.481 5.9964C19.551 8.0264 22.5 11.5404 22.5 15.0964C22.5 18.5834 19.85 22.1704 15.5 22.1704C11.15 22.1704 8.5 18.5834 8.5 15.0964Z" stroke="black" stroke-width="1.5"/>
                  <path d="M19 15.6704C19 17.8804 17.5 18.6704 16 18.6704" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
              <span class="">Boosts Blood Flow and Expansion</span>
            </li>
            <li>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                  <path d="M9.5 3.17041V1.17041H15.5V3.17041H9.5ZM11.5 14.1704H13.5V8.17041H11.5V14.1704ZM12.5 22.1704C11.2667 22.1704 10.104 21.9331 9.012 21.4584C7.92 20.9837 6.966 20.3377 6.15 19.5204C5.334 18.7031 4.68833 17.7487 4.213 16.6574C3.73767 15.5661 3.5 14.4037 3.5 13.1704C3.5 11.9371 3.73767 10.7744 4.213 9.68241C4.68833 8.59041 5.334 7.63641 6.15 6.82041C6.966 6.00441 7.92033 5.35874 9.013 4.88341C10.1057 4.40808 11.268 4.17041 12.5 4.17041C13.5333 4.17041 14.525 4.33708 15.475 4.67041C16.425 5.00374 17.3167 5.48708 18.15 6.12041L19.55 4.72041L20.95 6.12041L19.55 7.52041C20.1833 8.35374 20.6667 9.24541 21 10.1954C21.3333 11.1454 21.5 12.1371 21.5 13.1704C21.5 14.4037 21.2623 15.5664 20.787 16.6584C20.3117 17.7504 19.666 18.7044 18.85 19.5204C18.034 20.3364 17.0797 20.9824 15.987 21.4584C14.8943 21.9344 13.732 22.1717 12.5 22.1704ZM12.5 20.1704C14.4333 20.1704 16.0833 19.4871 17.45 18.1204C18.8167 16.7537 19.5 15.1037 19.5 13.1704C19.5 11.2371 18.8167 9.58708 17.45 8.22041C16.0833 6.85374 14.4333 6.17041 12.5 6.17041C10.5667 6.17041 8.91667 6.85374 7.55 8.22041C6.18333 9.58708 5.5 11.2371 5.5 13.1704C5.5 15.1037 6.18333 16.7537 7.55 18.1204C8.91667 19.4871 10.5667 20.1704 12.5 20.1704Z" fill="black"/>
                </svg>
              </span>
              <span class="">No More Weak or Short Sessions</span>
            </li>
            <li>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                  <path d="M17.3 3.47043C17.3 3.23174 17.3948 3.00282 17.5636 2.83404C17.7324 2.66526 17.9613 2.57043 18.2 2.57043H21.2C21.4387 2.57043 21.6676 2.66526 21.8364 2.83404C22.0051 3.00282 22.1 3.23174 22.1 3.47043V6.47043C22.1 6.70913 22.0051 6.93805 21.8364 7.10683C21.6676 7.27561 21.4387 7.37043 21.2 7.37043C20.9613 7.37043 20.7323 7.27561 20.5636 7.10683C20.3948 6.93805 20.3 6.70913 20.3 6.47043V5.64243L14.936 11.0064C14.7672 11.175 14.5385 11.2696 14.3 11.2696C14.0615 11.2696 13.8327 11.175 13.664 11.0064L10.7 8.04243L5.63596 13.1064C5.55357 13.1949 5.45421 13.2658 5.34381 13.315C5.23341 13.3642 5.11424 13.3906 4.99339 13.3927C4.87255 13.3949 4.75251 13.3726 4.64045 13.3274C4.52838 13.2821 4.42658 13.2147 4.34112 13.1293C4.25566 13.0438 4.18828 12.942 4.14302 12.83C4.09775 12.7179 4.07552 12.5979 4.07765 12.477C4.07979 12.3562 4.10624 12.237 4.15543 12.1266C4.20462 12.0162 4.27554 11.9168 4.36396 11.8344L10.064 6.13443C10.2327 5.96589 10.4615 5.87123 10.7 5.87123C10.9385 5.87123 11.1672 5.96589 11.336 6.13443L14.3 9.09843L19.028 4.37043H18.2C17.9613 4.37043 17.7324 4.27561 17.5636 4.10683C17.3948 3.93805 17.3 3.70913 17.3 3.47043ZM4.99996 16.9704C5.23866 16.9704 5.46758 17.0653 5.63636 17.234C5.80514 17.4028 5.89996 17.6317 5.89996 17.8704V20.8704C5.89996 21.1091 5.80514 21.338 5.63636 21.5068C5.46758 21.6756 5.23866 21.7704 4.99996 21.7704C4.76127 21.7704 4.53235 21.6756 4.36357 21.5068C4.19479 21.338 4.09996 21.1091 4.09996 20.8704V17.8704C4.09996 17.6317 4.19479 17.4028 4.36357 17.234C4.53235 17.0653 4.76127 16.9704 4.99996 16.9704ZM10.7 14.2704C10.7 14.0317 10.6051 13.8028 10.4364 13.634C10.2676 13.4653 10.0387 13.3704 9.79996 13.3704C9.56127 13.3704 9.33235 13.4653 9.16357 13.634C8.99479 13.8028 8.89996 14.0317 8.89996 14.2704V20.8704C8.89996 21.1091 8.99479 21.338 9.16357 21.5068C9.33235 21.6756 9.56127 21.7704 9.79996 21.7704C10.0387 21.7704 10.2676 21.6756 10.4364 21.5068C10.6051 21.338 10.7 21.1091 10.7 20.8704V14.2704ZM14.6 15.7704C14.8387 15.7704 15.0676 15.8653 15.2364 16.034C15.4051 16.2028 15.5 16.4317 15.5 16.6704V20.8704C15.5 21.1091 15.4051 21.338 15.2364 21.5068C15.0676 21.6756 14.8387 21.7704 14.6 21.7704C14.3613 21.7704 14.1324 21.6756 13.9636 21.5068C13.7948 21.338 13.7 21.1091 13.7 20.8704V16.6704C13.7 16.4317 13.7948 16.2028 13.9636 16.034C14.1324 15.8653 14.3613 15.7704 14.6 15.7704ZM20.3 11.8704C20.3 11.6317 20.2051 11.4028 20.0364 11.234C19.8676 11.0653 19.6387 10.9704 19.4 10.9704C19.1613 10.9704 18.9324 11.0653 18.7636 11.234C18.5948 11.4028 18.5 11.6317 18.5 11.8704V20.8704C18.5 21.1091 18.5948 21.338 18.7636 21.5068C18.9324 21.6756 19.1613 21.7704 19.4 21.7704C19.6387 21.7704 19.8676 21.6756 20.0364 21.5068C20.2051 21.338 20.3 21.1091 20.3 20.8704V11.8704Z" fill="black"/>
                </svg>
              </span>
              <span class="">Thicker, Fuller, Longer & Harder in Just Weeks</span>
            </li>
            <li>
              <span class="">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 25 25" fill="none">
                  <g clip-path="url(#clip0_7909_10499)">
                    <path d="M0.5 4.67041V6.17041H14.75V17.4204H10.133C9.7985 16.1312 8.639 15.1704 7.25 15.1704C5.861 15.1704 4.7015 16.1312 4.367 17.4204H3.5V13.6704H2V18.9204H4.367C4.7015 20.2097 5.861 21.1704 7.25 21.1704C8.639 21.1704 9.7985 20.2097 10.133 18.9204H16.367C16.7015 20.2097 17.861 21.1704 19.25 21.1704C20.639 21.1704 21.7985 20.2097 22.133 18.9204H24.5V12.8034L24.4528 12.6857L22.9528 8.18566L22.79 7.67041H16.25V4.67041H0.5ZM1.25 7.67041V9.17041H8V7.67041H1.25ZM16.25 9.17041H21.7108L23 13.0142V17.4204H22.133C21.7985 16.1312 20.639 15.1704 19.25 15.1704C17.861 15.1704 16.7015 16.1312 16.367 17.4204H16.25V9.17041ZM2 10.6704V12.1704H6.5V10.6704H2ZM7.25 16.6704C8.08775 16.6704 8.75 17.3327 8.75 18.1704C8.75 19.0082 8.08775 19.6704 7.25 19.6704C6.41225 19.6704 5.75 19.0082 5.75 18.1704C5.75 17.3327 6.41225 16.6704 7.25 16.6704ZM19.25 16.6704C20.0877 16.6704 20.75 17.3327 20.75 18.1704C20.75 19.0082 20.0877 19.6704 19.25 19.6704C18.4123 19.6704 17.75 19.0082 17.75 18.1704C17.75 17.3327 18.4123 16.6704 19.25 16.6704Z" fill="black"/>
                  </g>
                  <defs>
                    <clipPath id="clip0_7909_10499">
                      <rect width="24" height="24" fill="white" transform="translate(0.5 0.17041)"/>
                    </clipPath>
                  </defs>
                </svg>
              </span>
              <span class="">FREE Rushed Shipping on All Orders</span>
            </li>
          </ul>
          <div class="flex gap-[15px] items-start ">
            <picture class="max-w-[51px] flex-[0_0_51px] mx-auto rounded-full overflow-hidden">
              <source srcset="<?=$image_path;?>/home/s1-profile.webp" type="image/webp">
              <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s1-profile.jpg" alt="" class="transition-transform duration-1000" width="51" height="50">
            </picture>
            <div class="">
              <picture class="max-w-[91px] lg:flex-[0_0_91px] mb-[10px] block">
                <source srcset="<?=$image_path;?>/icons/stars2.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/stars2.png" alt="" class="transition-transform duration-1000" width="91" height="26">
              </picture>
              <p class="mb-[10px]"><b>Game Changer!</b> - “I measured after three weeks, and the difference was real. Thicker, harder, and more solid every time. Penaril works.”</p>
              <div class="flex gap-[10px]">
                <span class="font-[600]">Jason T.,</span>
                <div class="flex items-center gap-[5px] text-[14px] text-[#0E7042]  lg:col-span-2  lg:order-4">
                  <span class="size-[16px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                      <g clip-path="url(#clip0_8375_167)">
                        <path d="M8 1.57129L2 4.23796V8.23796C2 11.938 4.56 15.398 8 16.238C11.44 15.398 14 11.938 14 8.23796V4.23796L8 1.57129ZM12.6667 8.23796C12.6667 11.2513 10.68 14.0313 8 14.858C5.32 14.0313 3.33333 11.2513 3.33333 8.23796V5.10462L8 3.03129L12.6667 5.10462V8.23796ZM4.94 8.63129L4 9.57129L6.66667 12.238L12 6.90462L11.06 5.95796L6.66667 10.3513L4.94 8.63129Z" fill="#0E7042"/>
                      </g>
                      <defs>
                        <clipPath id="clip0_8375_167">
                          <rect width="16" height="16" fill="white" transform="translate(0 0.904297)"/>
                        </clipPath>
                      </defs>
                    </svg>
                  </span>
                  <span class="leading-none pt-[4px]">Verified User</span>
                </div>
              </div>
            </div>
          </div>
          <div class="hidden lg:block mt-[40px]">
            <a href="<?=$base_url;?>/advancedxt/treatment" class="py-[10px] px-[20px] uppercase block w-full max-w-[400px] bg-[#262626] hover:bg-[#4D4D4D] text-[18px] lg:text-[20px] text-white transition-all ease-in-out rounded-[5px] font-[500] text-center">RUSH MY ORDER</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Section 2 -->
  <section class="py-[50px] lg:py-[100px] border-b border-[#262626]">
    <div class="container max-w-[1352px]">
      <h2 class="mb-[10px] text-[50px] lg:text-[60px] xl:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-[120%] lg:text-center uppercase">Science-Backed Solutions</h2>
      <h3 class="text-[18px] lg:text-[20px] mb-[40px]  lg:text-center">Penaril delivers a clinically dosed formula for PEAK erection size and hardness.</h3>
      <div class="flex flex-col lg:flex-row gap-[40px] md:mb-[60px]">
        <div class="flex-grow">
          <div class="hidden border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]  lg:grid">
            <div class="">
              <h3 class="text-[24px] font-['Anton'] leading-none uppercase">INGREDIENT</h3>
            </div>
            <div class="lg:col-span-2">
              <h3 class="text-[24px] font-['Anton'] leading-none uppercase">WHAT IT IS</h3>
            </div>
            <div class="lg:col-span-2">
              <h3 class="text-[24px] font-['Anton'] leading-none uppercase">Value For You</h3>
            </div>
          </div>
          <div class="grid border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]">
            <div class="">
              <div class="inline-block md:block rounded-full uppercase bg-[#D1D5DB] py-[10px] px-[20px] text-center font-[600] text-[14px]">Fenugreek</div>
            </div>
            <div class="lg:col-span-2">
              <p>A natural extract standardized to 50% Fenosides, known for improving nutrient absorption and blood circulation.</p>
            </div>
            <div class="lg:col-span-2">
              <p>Fuels tissue growth and helps increase size and volume through enhanced delivery of key compounds.</p>
            </div>
          </div>
          <div class="grid border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]">
            <div class="">
              <div class="inline-block md:block rounded-full uppercase bg-[#D1D5DB] py-[10px] px-[20px] text-center font-[600] text-[14px]">Long Jack</div>
            </div>
            <div class="lg:col-span-2">
              <p>A powerful herbal extract that promotes strong circulation and sustained cellular expansion.</p>
            </div>
            <div class="lg:col-span-2">
              <p>Supports continuous growth in both length and girth by improving blood flow to erectile tissue.</p>
            </div>
          </div>
          <div class="grid border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]">
            <div class="">
              <div class="inline-block md:block rounded-full uppercase bg-[#D1D5DB] py-[10px] px-[20px] text-center font-[600] text-[14px]">KSM-66</div>
            </div>
            <div class="lg:col-span-2">
              <p>A high-potency adaptogen that helps maintain balance and endurance.</p>
            </div>
            <div class="lg:col-span-2">
              <p>Reinforces physical stamina and supports recovery for stronger, more consistent performance.</p>
            </div>
          </div>
          <div class="grid border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]">
            <div class="">
              <div class="inline-block md:block rounded-full uppercase bg-[#D1D5DB] py-[10px] px-[20px] text-center font-[600] text-[14px]">ZMA Complex</div>
            </div>
            <div class="lg:col-span-2">
              <p>A synergistic blend that aids recovery and male vitality.</p>
            </div>
            <div class="lg:col-span-2">
              <p>Keeps the body in prime condition for steady, natural enlargement and stronger erections.</p>
            </div>
          </div>
          <div class="grid border-t border-[#262626] py-[20px] lg:grid-cols-5 gap-y-[20px] gap-x-[30px]">
            <div class="">
              <div class="inline-block md:block rounded-full uppercase bg-[#D1D5DB] py-[10px] px-[20px] text-center font-[600] text-[14px]">N.O.V.A. Blend</div>
            </div>
            <div class="lg:col-span-2">
              <p>Includes L-Arginine, Tribulus, HGW, Maca Root, and L-Citrulline.</p>
            </div>
            <div class="lg:col-span-2">
              <p>Enhances blood flow, boosts penile expansion, and supports harder, fuller erections over time.</p>
            </div>
          </div>
        </div>
        <picture class="max-w-[376px] lg:flex-[0_0_376px]">
          <source srcset="<?=$image_path;?>/home/s2-label.webp" type="image/webp">
          <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s2-label.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="376" height="479">
        </picture>
      </div>
      <div class="text-center hidden md:block">
        <a href="<?=$base_url;?>/advancedxt/treatment" class="py-[10px] px-[20px] uppercase block w-full max-w-[300px] bg-[#48D393] hover:bg-[#3CB77E] text-[18px] lg:text-[20px] text-white transition-all ease-in-out mx-auto rounded-[5px] font-[500]">RUSH MY ORDER</a>
      </div>
    </div>
  </section>
  <!-- Section 3 -->
  <section class="bg-[#262626] text-white py-[50px] lg:py-[100px] border-b border-[#FAFAFA]">
    <div class="container max-w-[1352px]">
      <div class="mb-[60px]">
        <h2 class="mb-[60px] text-[50px] lg:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-none text-center ">
          <span class="mb-[20px] block">THE PENARIL</span>
          <span class="bg-white text-[#262626] inline-block px-[30px] py-[10px]">ADVANTAGE</span>
        </h2>
        <div class="md:order-2 text-center">
          <picture class="md:hidden max-w-[410px] mx-auto">
            <source srcset="<?=$image_path;?>/home/s3-label-mb.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s3-label-mb.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="410" height="950">
          </picture>
          <picture class="hidden md:block max-w-[800px] mx-auto">
            <source srcset="<?=$image_path;?>/home/s3-label-dk.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s3-label-dk.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="800" height="950">
          </picture>
        </div>
      </div>
      <div class="">
        <div class="flex flex-col lg:flex-row gap-[40px] xl:gap-[80px]">
          <picture class="max-w-[558px] lg:flex-[0_0_558px]">
            <source srcset="<?=$image_path;?>/home/s3-image.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s3-image.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="558" height="649">
          </picture>
          <div class="flex-grow">
            <h2 class="mb-[10px] text-[50px] lg:text-[60px] xl:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-[120%]">EXPERIENCE THE <br class="hidden lg:block">DIFFERENCE</h2>
            <h3 class="text-[18px] lg:text-[20px] font-[700] mb-[40px] uppercase">Premium Formula, Designed for Real Growth</h3>
            <div class="grid md:grid-cols-2 gap-[30px]">
              <div class="">
                <div class="size-[30px] mb-[10px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                    <path d="M27.1875 13.2954C26.9389 13.2954 26.7004 13.1966 26.5246 13.0208C26.3488 12.845 26.25 12.6065 26.25 12.3579V5.25165L18.4688 13.0329C18.2919 13.2037 18.0551 13.2982 17.8093 13.296C17.5635 13.2939 17.3284 13.1953 17.1546 13.0215C16.9807 12.8477 16.8821 12.6125 16.88 12.3667C16.8779 12.1209 16.9724 11.8841 17.1431 11.7073L24.9244 3.92603H17.8181C17.5695 3.92603 17.331 3.82725 17.1552 3.65144C16.9794 3.47562 16.8806 3.23717 16.8806 2.98853C16.8806 2.73988 16.9794 2.50143 17.1552 2.32561C17.331 2.1498 17.5695 2.05103 17.8181 2.05103H27.1931C27.4418 2.05103 27.6802 2.1498 27.856 2.32561C28.0319 2.50143 28.1306 2.73988 28.1306 2.98853V12.3635C28.1306 12.6122 28.0319 12.8506 27.856 13.0264C27.6802 13.2023 27.4418 13.301 27.1931 13.301L27.1875 13.2954ZM2.81251 17.0454C3.06115 17.0454 3.29961 17.1442 3.47542 17.32C3.65124 17.4958 3.75001 17.7343 3.75001 17.9829V25.0891L11.5313 17.3079C11.7081 17.1371 11.9449 17.0426 12.1907 17.0448C12.4365 17.0469 12.6716 17.1455 12.8455 17.3193C13.0193 17.4931 13.1179 17.7283 13.12 17.9741C13.1222 18.2199 13.0277 18.4567 12.8569 18.6335L5.07563 26.4148H12.1819C12.4305 26.4148 12.669 26.5135 12.8448 26.6894C13.0206 26.8652 13.1194 27.1036 13.1194 27.3523C13.1194 27.6009 13.0206 27.8394 12.8448 28.0152C12.669 28.191 12.4305 28.2898 12.1819 28.2898H2.80688C2.55824 28.2898 2.31979 28.191 2.14397 28.0152C1.96816 27.8394 1.86938 27.6009 1.86938 27.3523V17.9773C1.86938 17.7286 1.96816 17.4902 2.14397 17.3144C2.31979 17.1385 2.55824 17.0398 2.80688 17.0398L2.81251 17.0454Z" fill="#01A95B"/>
                  </svg>
                </div>
                <h4 class="text-[20px] font-[700] mb-[10px] uppercase">BIGGER SIZE</h4>
                <p class="text-[#D1D5DB]">Penaril amplifies the density of your penile tissue GUARANTEED. You'll notice a massive difference in length and girth over time.</p>
              </div>
              <div class="">
                <div class="size-[30px] mb-[10px]">
                    <img src="/images/advancedxt/home/icon2.png" class="img-fluid" alt="">
                </div>
                <h4 class="text-[20px] font-[700] mb-[10px] uppercase">HARDER ERECTIONS</h4>
                <p class="text-[#D1D5DB]">Penaril significantly improves blood flow to the penis, resulting in thicker, fuller, and HARDER erections. Feel the difference within WEEKS!</p>
              </div>
              <div class="">
                <div class="size-[30px] mb-[10px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                    <g clip-path="url(#clip0_7878_5211)">
                      <path d="M15 10.1704V16.4204M3.75 16.4204C3.75 17.8978 4.04099 19.3607 4.60636 20.7256C5.17172 22.0905 6.00039 23.3307 7.04505 24.3754C8.08971 25.42 9.3299 26.2487 10.6948 26.8141C12.0597 27.3794 13.5226 27.6704 15 27.6704C16.4774 27.6704 17.9403 27.3794 19.3052 26.8141C20.6701 26.2487 21.9103 25.42 22.955 24.3754C23.9996 23.3307 24.8283 22.0905 25.3936 20.7256C25.959 19.3607 26.25 17.8978 26.25 16.4204C26.25 14.943 25.959 13.4801 25.3936 12.1152C24.8283 10.7503 23.9996 9.51012 22.955 8.46546C21.9103 7.4208 20.6701 6.59213 19.3052 6.02677C17.9403 5.4614 16.4774 5.17041 15 5.17041C13.5226 5.17041 12.0597 5.4614 10.6948 6.02677C9.3299 6.59213 8.08971 7.4208 7.04505 8.46546C6.00039 9.51012 5.17172 10.7503 4.60636 12.1152C4.04099 13.4801 3.75 14.943 3.75 16.4204Z" stroke="#01A95B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                      <line x1="23.0795" y1="9.2344" x2="27.0141" y2="5.6786" stroke="#01A95B" stroke-width="2"/>
                      <line x1="20" y1="1.42041" x2="10" y2="1.42041" stroke="#01A95B" stroke-width="2.5"/>
                    </g>
                    <defs>
                      <clipPath id="clip0_7878_5211">
                        <rect width="30" height="30" fill="white" transform="translate(0 0.17041)"/>
                      </clipPath>
                    </defs>
                  </svg>
                </div>
                <h4 class="text-[20px] font-[700] mb-[10px] uppercase">FAST RESULTS</h4>
                <p class="text-[#D1D5DB]">Penaril is the fastest acting penis enlargement treatment on the market today. 96% of men see MASSIVE improvements to length and girth within 3-4 weeks of regular use. Maximum benefits occur after 8-10 weeks of daily use.</p>
              </div>
              <div class="">
                <div class="size-[30px] mb-[10px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.4468 2.94958C12.0668 2.58921 12.8036 2.49152 13.4951 2.67801C14.1866 2.86449 14.7763 3.31988 15.1344 3.94403L18.5076 9.82862C18.8655 10.4529 18.9625 11.1948 18.7773 11.8911C18.5921 12.5874 18.1399 13.1812 17.52 13.5418L16.4808 14.146C16.1737 14.3246 15.8346 14.4405 15.483 14.4871C15.1314 14.5337 14.7741 14.5101 14.4316 14.4176C14.089 14.3252 13.7679 14.1657 13.4866 13.9482C13.2053 13.7308 12.9693 13.4596 12.792 13.1503L10.7016 9.50358C9.77938 10.4658 9.15855 11.6799 8.9164 12.9947C8.67424 14.3095 8.82145 15.6671 9.3397 16.8983C9.85796 18.1295 10.7244 19.1801 11.8311 19.9192C12.9378 20.6583 14.236 21.0534 15.564 21.0552L15.5724 21.0564H15.5796C17.3796 21.054 18.8592 20.1115 19.89 18.6144H17.2056C16.9669 18.6144 16.738 18.5189 16.5692 18.349C16.4004 18.179 16.3056 17.9485 16.3056 17.7082C16.3056 17.4678 16.4004 17.2373 16.5692 17.0673C16.738 16.8974 16.9669 16.8019 17.2056 16.8019H21.4056H25.6056C25.8443 16.8019 26.0732 16.8974 26.242 17.0673C26.4108 17.2373 26.5056 17.4678 26.5056 17.7082C26.5056 17.9485 26.4108 18.179 26.242 18.349C26.0732 18.5189 25.8443 18.6144 25.6056 18.6144H21.9876C20.8716 20.764 18.9936 22.4787 16.4724 22.8109V24.9412H20.3724C20.6111 24.9412 20.84 25.0367 21.0088 25.2067C21.1776 25.3766 21.2724 25.6071 21.2724 25.8475C21.2724 26.0878 21.1776 26.3184 21.0088 26.4883C20.84 26.6583 20.6111 26.7537 20.3724 26.7537H10.7724C10.5337 26.7537 10.3048 26.6583 10.136 26.4883C9.96724 26.3184 9.87241 26.0878 9.87241 25.8475C9.87241 25.6071 9.96724 25.3766 10.136 25.2067C10.3048 25.0367 10.5337 24.9412 10.7724 24.9412H14.6724V22.8218C13.0325 22.6472 11.4774 21.9999 10.1936 20.9576C8.90982 19.9153 7.9519 18.5222 7.43471 16.9455C6.91752 15.3687 6.86301 13.6752 7.27772 12.068C7.69244 10.4608 8.55877 9.00822 9.77281 7.88441L9.41882 7.26816C9.24147 6.95891 9.12637 6.6175 9.08008 6.26345C9.03379 5.90939 9.05723 5.54962 9.14906 5.20469C9.24088 4.85976 9.39929 4.53642 9.61523 4.25315C9.83118 3.96987 10.1004 3.73221 10.4076 3.55374L11.4468 2.94958ZM13.5756 4.85028C13.456 4.64294 13.2596 4.4918 13.0295 4.42997C12.7994 4.36814 12.5543 4.40066 12.348 4.52041L11.3088 5.12458C11.1022 5.24465 10.9513 5.44244 10.8894 5.67446C10.8276 5.90648 10.8597 6.15374 10.9788 6.36191L14.352 12.2465C14.4112 12.3496 14.4899 12.4399 14.5837 12.5124C14.6776 12.5848 14.7847 12.6379 14.8989 12.6687C15.0131 12.6994 15.1322 12.7072 15.2495 12.6916C15.3667 12.6759 15.4797 12.6372 15.582 12.5776L16.6212 11.9734C16.7236 11.9139 16.8133 11.8346 16.8853 11.7401C16.9572 11.6456 17.0099 11.5378 17.0405 11.4227C17.071 11.3077 17.0787 11.1878 17.0632 11.0697C17.0477 10.9517 17.0092 10.8379 16.95 10.7349L13.5756 4.85028Z" fill="#01A95B"/>
                  </svg>
                </div>
                <h4 class="text-[20px] font-[700] mb-[10px] uppercase">ADVANCED FORMULATION</h4>
                <p class="text-[#D1D5DB]">Each capsule is made with premium, lab-tested ingredients under strict quality control for maximum effectiveness and safety.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Section 4 -->
  <section class="py-[50px] lg:py-[100px] border-b border-[#262626] bg-[#F4F4F4]">
    <div class="container max-w-[1352px]">
      <div class="grid md:grid-cols-2 gap-[50px]">
        <div class="md:order-2">
          <picture class="max-w-[630px] mx-auto">
            <source srcset="<?=$image_path;?>/home/s4-image.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s4-image.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="630" height="631">
          </picture>
        </div>
        <div class="md:order-1">
          <h2 class="mb-[10px] text-[50px] lg:text-[60px] xl:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-[120%]">THE POWER <br>BEHIND PENARIL</h2>
          <h3 class="text-[18px] font-[700] mb-[20px]">The Dual Matrix System That Drives Real Penile Growth</h3>
          <p class="mb-[20px]">Penaril combines PEN-EX Technology and N.O.V.A. Technology to deliver the most advanced penis enlargement system ever formulated.</p>
          <p class="mb-[20px]">PEN-EX Technology focuses on physical expansion, increasing blood flow and nutrient delivery to penile chambers. This process helps expand tissue capacity for greater length, girth, and hardness.</p>
          <p class="mb-[20px]">N.O.V.A. Technology supports recovery and performance. It reinforces your body’s natural enlargement cycle, maintaining consistent blood flow, stamina, and strength for long-term growth.</p>
          <p class="">While most supplements only aim to boost performance temporarily, Penaril works from within—fueling steady tissue development and real, lasting results.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- Section 5 -->
  <section class="py-[50px] lg:py-[100px] border-b border-[#262626] bg-[#F4F4F4]">
    <div class="container max-w-[1152px]">
      <div class="grid gap-[40px] md:grid-cols-2 lg:gap-[60px]">
        <div class="md:order-2">
          <picture class="max-w-[501px] mx-auto">
            <source srcset="<?=$image_path;?>/home/s5-image.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/home/s5-image.jpg" alt="" class="transition-transform duration-1000" loading="lazy" width="501" height="631">
          </picture>
        </div>
        <div class="md:order-1 md:col-span-2">
          <h2 class="text-[50px] lg:text-[60px] xl:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-[120%] md:text-center">GET BIGGER. HARDER. LONGER.</h2>
        </div>
        <div class="md:order-3">
          <div class="flex gap-[20px] mb-[30px] items-start">
            <div class="flex-[0_0_50px] size-[50px] font-['Anton'] rounded-full border-[#262626] border-[3px] leading-none flex justify-center items-center text-[35px]">1</div>
            <div>
              <div class="flex items-center mb-[15px] gap-[10px]">
                <div class="flex-auto max-w-[50px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="51" viewBox="0 0 50 51" fill="none">
                    <path d="M38.5416 27.2539C34.5833 27.2539 31.25 30.6081 31.25 34.5456C31.25 39.9831 38.5416 48.0872 38.5416 48.0872C38.5416 48.0872 45.8333 39.9831 45.8333 34.5456C45.8333 30.6081 42.5 27.2539 38.5416 27.2539ZM38.5416 37.2747C37.0833 37.2747 36.0416 36.0247 36.0416 34.7747C36.0416 33.3164 37.2916 32.2747 38.5416 32.2747C39.7916 32.2747 41.0416 33.5039 41.0416 34.7747C41.25 36.0247 40 37.2747 38.5416 37.2747ZM33.1458 48.0872H14.5833C13.4782 48.0872 12.4184 47.6483 11.637 46.8668C10.8556 46.0854 10.4166 45.0256 10.4166 43.9206V6.42057C10.4166 4.10807 12.2708 2.25391 14.5833 2.25391H35.4166C36.5217 2.25391 37.5815 2.69289 38.3629 3.47429C39.1443 4.2557 39.5833 5.3155 39.5833 6.42057V23.1497C39.25 23.0872 38.8958 23.0872 38.5416 23.0872C37.5 23.0872 36.4583 23.2539 35.4166 23.5456V10.5872H14.5833V39.7539H28.2083C29.4583 42.8789 31.5 45.9414 33.1458 48.0872Z" fill="#262626"/>
                  </svg>
                </div>
                <h3 class="text-[24px] font-[700] uppercase">ORDER PENARIL</h3>
              </div>
              <p class="">Stock runs out fast. Secure your Penaril supply today before it’s gone. Every dose pushes you closer to the size and power you’ve been waiting for.</p>
            </div>
          </div>
          <div class="flex gap-[20px] mb-[30px] items-start">
            <div class="flex-[0_0_50px] size-[50px] font-['Anton'] rounded-full border-[#262626] border-[3px] leading-none flex justify-center items-center text-[35px]">2</div>
            <div>
              <div class="flex items-center mb-[15px] gap-[10px]">
                <div class="flex-auto max-w-[50px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="51" viewBox="0 0 60 61" fill="none">
                    <path d="M21.0851 51.8188C24.4226 51.8188 27.5626 50.5188 29.9226 48.1588L47.7576 30.3263C50.096 27.9785 51.4088 24.7996 51.4083 21.4858C51.4078 18.1721 50.0942 14.9935 47.7551 12.6463C46.5964 11.4828 45.2185 10.5605 43.7012 9.93266C42.1838 9.30487 40.5571 8.98408 38.9151 8.98882C35.5776 8.98882 32.4401 10.2888 30.0801 12.6488L12.2451 30.4813C9.90591 32.8285 8.59227 36.0071 8.5918 39.3208C8.59133 42.6346 9.90408 45.8135 12.2426 48.1613C13.4015 49.3252 14.7798 50.2477 16.2976 50.8755C17.8154 51.5033 19.4426 51.8239 21.0851 51.8188ZM33.6126 16.1838C34.3071 15.4859 35.1331 14.9325 36.0428 14.5557C36.9525 14.179 37.9279 13.9863 38.9126 13.9888C40.9175 13.9888 42.8026 14.7688 44.2176 16.1838C45.6222 17.5913 46.4113 19.4985 46.4118 21.4871C46.4123 23.4756 45.6241 25.3831 44.2201 26.7913L36.9876 34.0213L26.3826 23.4113L33.6126 16.1838Z" fill="#262626"/>
                  </svg>
                </div>
                <h3 class="text-[24px] font-[700] uppercase leading-none">TAKE 1 DOSE A DAY</h3>
              </div>
              <p class="">Take it daily. Let the formula flood your system, fueling blood flow, tissue expansion, and stamina that keeps building.</p>
            </div>
          </div>
          <div class="flex gap-[20px] items-start">
            <div class="flex-[0_0_50px] size-[50px] font-['Anton'] rounded-full border-[#262626] border-[3px] leading-none flex justify-center items-center text-[35px]">3</div>
            <div>
              <div class="flex items-center mb-[15px] gap-[10px]">
                <div class="flex-auto max-w-[50px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="51" viewBox="0 0 60 61" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M57.1842 17.1163C56.6113 17.3219 55.9917 17.3605 55.3977 17.2277C54.8036 17.095 54.2594 16.7962 53.8285 16.3663L51.4628 13.9963L33.4757 31.9834C33.1772 32.2821 32.8227 32.5191 32.4326 32.6807C32.0425 32.8424 31.6244 32.9256 31.2021 32.9256C30.7798 32.9256 30.3617 32.8424 29.9716 32.6807C29.5815 32.5191 29.227 32.2821 28.9285 31.9834L22.0671 25.122L5.72138 41.4677C5.42473 41.7746 5.06993 42.0193 4.6777 42.1875C4.28547 42.3558 3.86365 42.4443 3.43686 42.4478C3.01007 42.4513 2.58685 42.3698 2.19191 42.208C1.79696 42.0462 1.43819 41.8073 1.13654 41.5054C0.834884 41.2034 0.596383 40.8444 0.434952 40.4493C0.273521 40.0542 0.192393 39.631 0.196302 39.2042C0.20021 38.7774 0.289077 38.3556 0.457717 37.9636C0.626357 37.5715 0.871392 37.2169 1.17853 36.9206L19.7871 18.2991C20.0856 18.0005 20.44 17.7635 20.8301 17.6018C21.2202 17.4402 21.6384 17.357 22.0607 17.357C22.4829 17.357 22.9011 17.4402 23.2912 17.6018C23.6813 17.7635 24.0357 18.0005 24.3342 18.2991L31.2 25.1649L46.9157 9.44915L44.55 7.08343C44.1192 6.65317 43.8194 6.10939 43.6856 5.5154C43.5519 4.92142 43.5895 4.30165 43.7943 3.72825C43.9991 3.15484 44.3625 2.65139 44.8422 2.27648C45.322 1.90158 45.8983 1.67065 46.5042 1.61057C50.4171 1.22486 52.6671 1.22486 56.4342 1.61057C57.1694 1.68659 57.856 2.01365 58.3782 2.53667C58.9004 3.05969 59.2265 3.7467 59.3014 4.482C59.6914 8.24486 59.6871 10.4991 59.3014 14.4077C59.2411 15.0133 59.0101 15.5893 58.6353 16.0688C58.2606 16.5483 57.7574 16.9116 57.1842 17.1163ZM50.2285 23.5791C50.7141 23.1083 51.3359 22.8026 52.0054 22.7056C52.6749 22.6087 53.3578 22.7254 53.9571 23.0391L58.1228 25.2249C58.6618 25.5085 59.1091 25.9395 59.4126 26.4676C59.7161 26.9957 59.8633 27.5992 59.8371 28.2077L58.6542 56.442C58.6199 57.2712 58.2662 58.0551 57.6671 58.6294C57.068 59.2038 56.2699 59.5241 55.44 59.5234H46.9885C46.7044 59.5234 46.4318 59.4105 46.2309 59.2096C46.03 59.0087 45.9171 58.7362 45.9171 58.452V28.212C45.9168 28.0681 45.9455 27.9257 46.0015 27.7931C46.0574 27.6606 46.1395 27.5407 46.2428 27.4406L50.2285 23.5791ZM40.56 58.452C40.56 58.7362 40.4471 59.0087 40.2461 59.2096C40.0452 59.4105 39.7727 59.5234 39.4885 59.5234H23.4171C23.1329 59.5234 22.8604 59.4105 22.6595 59.2096C22.4585 59.0087 22.3457 58.7362 22.3457 58.452V33.5349C22.3457 33.4491 22.41 33.3806 22.4957 33.3891C23.1942 33.4234 23.88 33.6891 24.4457 34.182L31.4957 40.3706C31.6978 40.5485 31.9596 40.6438 32.2288 40.6374C32.498 40.631 32.755 40.5235 32.9485 40.3363L38.7428 34.7134C38.8941 34.5668 39.0852 34.468 39.2923 34.4295C39.4994 34.3909 39.7133 34.4142 39.9072 34.4965C40.1011 34.5788 40.2665 34.7165 40.3826 34.8923C40.4987 35.0681 40.5604 35.2742 40.56 35.4849V58.452ZM15.15 39.3249L1.82138 52.9363C1.23149 53.5367 0.900649 54.3446 0.899955 55.1863V56.3091C0.899955 58.0834 2.33995 59.5234 4.11424 59.5234H15.9171C16.2013 59.5234 16.4738 59.4105 16.6747 59.2096C16.8756 59.0087 16.9885 58.7362 16.9885 58.452V40.0749C16.9889 39.8616 16.9257 39.6531 16.8069 39.476C16.6881 39.2989 16.5192 39.1613 16.3218 39.0808C16.1243 39.0002 15.9074 38.9804 15.6986 39.0239C15.4898 39.0674 15.2988 39.1722 15.15 39.3249Z" fill="#262626"/>
                  </svg>
                </div>
                <h3 class="text-[24px] font-[700] uppercase leading-none">WITNESS REAL GROWTH</h3>
              </div>
              <p class="">Bigger, thicker, and stronger results that only get better with time.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section x-data="{
    reviewItems: [
      {
        title: '“Finally, Real Penis Growth”',
        content: 'I’ve tried everything before Penaril. Pumps, pills, you name it. This is the first time I actually saw real size gains. I measured twice because I couldn’t believe it—up almost an inch in four weeks.',
        name: 'Michael R.',
        date: '10/10/2025',
        likes: 18,
      },
      {
        title: '“It Actually Made Me Bigger”',
        content: 'You always doubt these products until you see it yourself. My erections are harder, and I’m visibly longer and thicker now. Even my wife noticed right away.',
        name: 'Brian T.',
        date: '10/09/2025',
        likes: 14,
      },
      {
        title: '“From Average to Big”',
        content: 'This changed everything. My size grew both in length and girth. I feel like I’m packing more every week. If you’re serious about getting bigger, this is it.',
        name: 'Patrick M.',
        date: '10/08/2025',
        likes: 8,
      },
      {
        title: '“Did What It Promised”',
        content: 'I didn’t expect real growth, but Penaril works. My penis is thicker, veins more defined, and I last longer. Giving four stars only because shipping took a few days.',
        name: 'Daniel S.',
        date: '10/08/2025',
        likes: 10,
      },
      {
        title: '“Real Enlargement, No Tricks”',
        content: 'I’ve gained 1.2 inches in 6 weeks. My penis looks fuller and heavier when erect. It’s not temporary swelling—it’s real tissue growth.',
        name: 'James L.',
        date: '10/08/2025',
        likes: 15,
      },
      {
        title: '“Harder and Visibly Longer”',
        content: 'After two weeks, I started seeing the difference. My erections are rock hard, and the extra length is noticeable. I’m impressed and more than satisfied.',
        name: 'Kyle A.',
        date: '10/07/2025',
        likes: 16,
      },
      {
        title: '“My Girth Increased Fast”',
        content: 'Penaril made me noticeably thicker in under a month. My partner keeps commenting on how much bigger I feel. This stuff is the real deal.',
        name: 'Robert P.',
        date: '10/05/2025',
        likes: 14,
      },
      {
        title: '“Huge Change in Size”',
        content: 'I’m seeing the kind of results I didn’t think were possible without surgery. Fuller, wider, and much heavier erections. I’m keeping this in my routine for good.',
        name: 'Anthony G.',
        date: '10/05/2025',
        likes: 13,
      },
      {
        title: '“This Made Me Grow”',
        content: 'The difference in both flaccid and erect size is massive. I used to be average; now I’m beyond that. It’s hard to describe how good that feels.',
        name: 'Derek H.',
        date: '10/04/2025',
        likes: 25,
      },
      {
        title: '“More Size, More Confidence”',
        content: 'I grew almost an inch and a half in total, and the thickness makes everything look bigger. My partner said, ‘You’ve definitely grown.’ That says it all.',
        name: 'Alan G.',
        date: '10/04/2025',
        likes: 26,
      },
      {
        title: '“Penaril Is Legit”',
        content: 'After years of disappointment with fake products, this actually worked. My penis feels dense and full, even when soft. The growth is permanent.',
        name: 'Leo D.',
        date: '10/03/2025',
        likes: 21,
      },
      {
        title: '“Incredible Girth Gains”',
        content: 'I didn’t realize how much girth mattered until now. I’m noticeably wider, and the fullness stays even after. This is exactly what I wanted.',
        name: 'Chad M.',
        date: '10/02/2025',
        likes: 23,
      },
      {
        title: '“Bigger Every Week”',
        content: 'The growth didn’t stop. Each week I could see a difference in both size and shape. It’s wild how much Penaril delivers with consistent use.',
        name: 'Tyler K.',
        date: '10/02/2025',
        likes: 20,
      },
      {
        title: '“Worth Every Dollar”',
        content: 'I’m bigger, harder, and lasting longer. My partner said it feels like I doubled in size. Penaril made that happen. I couldn’t be happier.',
        name: 'Steven J.',
        date: '10/01/2025',
        likes: 19,
      },
    ],
    visibleItems: 5,
    showMore() { 
      this.visibleItems = this.visibleItems > 5 ? 5 : this.reviewItems.length;
    }
  }"
  class="py-[50px] lg:py-[100px] border-b border-[#262626]">
    <div class="container max-w-[1352px]">
      <div class="mb-[50px] flex flex-col gap-[30px] md:flex-row md:justify-between">
        <div class="">
          <h3 class="font-[700] text-[25px] lg:text-[30px] mb-[10px] leading-none">Customer reviews & ratings</h3>
          <div class="flex items-center gap-[10px] mb-[5px]">
            <img src="/images/advancedxt/icon-stars.png" class="inline-block" alt="" width="108" height="21">
            <span class="text-[#646464]">(4.9 out of 5)</span>
          </div>
          <div class="text-[#646464]">Based on 3,454 reviews</div>
        </div>
        <div class="max-w-[400px] flex-auto">
          <div class="flex text-[#646464] items-center gap-[10px]">
            <span class="max-w-[55px] flex-grow">5 Stars</span>
            <div class="flex-grow rounded-full bg-[#E0E0E0] max-h-[10px]">
              <div class="rounded-full bg-[#262626] w-[90%] h-[10px]">&nbsp;</div>
            </div>
            <span class="max-w-[40px] flex-grow text-end">2,742</span>
          </div>
          <div class="flex text-[#646464] items-center gap-[10px]">
            <span class="max-w-[55px] flex-grow">4 Stars</span>
            <div class="flex-grow rounded-full bg-[#E0E0E0] max-h-[10px]">
              <div class="rounded-full bg-[#262626] w-[42%] h-[10px]">&nbsp;</div>
            </div>
            <span class="max-w-[40px] flex-grow text-end">528</span>
          </div>
          <div class="flex text-[#646464] items-center gap-[10px]">
            <span class="max-w-[55px] flex-grow">3 Stars</span>
            <div class="flex-grow rounded-full bg-[#E0E0E0] max-h-[10px]">
              <div class="rounded-full bg-[#262626] w-[23%] h-[10px]">&nbsp;</div>
            </div>
            <span class="max-w-[40px] flex-grow text-end">104</span>
          </div>
          <div class="flex text-[#646464] items-center gap-[10px]">
            <span class="max-w-[55px] flex-grow">2 Stars</span>
            <div class="flex-grow rounded-full bg-[#E0E0E0] max-h-[10px]">
              <div class="rounded-full bg-[#262626] w-[12%] h-[10px]">&nbsp;</div>
            </div>
            <span class="max-w-[40px] flex-grow text-end">58</span>
          </div>
          <div class="flex text-[#646464] items-center gap-[10px]">
            <span class="max-w-[55px] flex-grow">1 Stars</span>
            <div class="flex-grow rounded-full bg-[#E0E0E0] max-h-[10px]">
              <div class="rounded-full bg-[#262626] w-[5%] h-[10px]">&nbsp;</div>
            </div>
            <span class="max-w-[40px] flex-grow text-end">22</span>
          </div>
        </div>
      </div>
      <div class="">
        <div class="mb-[50px]">
          <template x-for="(item, index) in reviewItems.slice(0, visibleItems)" index="index">
            <div class="flex flex-col gap-[30px] lg:gap-[100px] lg:flex-row py-[30px] border-[#CCCCCC]" :class="{'border-b': index !== reviewItems.slice(0, visibleItems).length - 1}">
              <div class="grid grid-cols-2 gap-y-[10px] lg:grid-cols-1 lg:w-[150px] lg:max-w-[120px] ">
                <div class="col-span-2 lg:order-1">
                  <img src="/images/advancedxt/icon-stars.png" class="inline-block" alt="" width="108" height="21">
                </div>
                <div class="flex md:block text-[18px] font-[700]  lg:col-span-2 leading-none lg:order-2" >
                    <div x-text="item.name"></div>
                    <div class="flex md:hidden items-center ms-2.5 gap-[5px] text-[14px] text-[#0E7042]  lg:col-span-2  lg:order-4">
                            <span class="size-[16px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                      <g clip-path="url(#clip0_8375_167)">
                        <path d="M8 1.57129L2 4.23796V8.23796C2 11.938 4.56 15.398 8 16.238C11.44 15.398 14 11.938 14 8.23796V4.23796L8 1.57129ZM12.6667 8.23796C12.6667 11.2513 10.68 14.0313 8 14.858C5.32 14.0313 3.33333 11.2513 3.33333 8.23796V5.10462L8 3.03129L12.6667 5.10462V8.23796ZM4.94 8.63129L4 9.57129L6.66667 12.238L12 6.90462L11.06 5.95796L6.66667 10.3513L4.94 8.63129Z" fill="#0E7042"/>
                      </g>
                      <defs>
                        <clipPath id="clip0_8375_167">
                          <rect width="16" height="16" fill="white" transform="translate(0 0.904297)"/>
                        </clipPath>
                      </defs>
                    </svg>
                  </span>
                        <span class="leading-none pt-[4px]">Verified User</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center gap-[5px] text-[14px] text-[#0E7042]  lg:col-span-2  lg:order-4">
                  <span class="size-[16px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                      <g clip-path="url(#clip0_8375_167)">
                        <path d="M8 1.57129L2 4.23796V8.23796C2 11.938 4.56 15.398 8 16.238C11.44 15.398 14 11.938 14 8.23796V4.23796L8 1.57129ZM12.6667 8.23796C12.6667 11.2513 10.68 14.0313 8 14.858C5.32 14.0313 3.33333 11.2513 3.33333 8.23796V5.10462L8 3.03129L12.6667 5.10462V8.23796ZM4.94 8.63129L4 9.57129L6.66667 12.238L12 6.90462L11.06 5.95796L6.66667 10.3513L4.94 8.63129Z" fill="#0E7042"/>
                      </g>
                      <defs>
                        <clipPath id="clip0_8375_167">
                          <rect width="16" height="16" fill="white" transform="translate(0 0.904297)"/>
                        </clipPath>
                      </defs>
                    </svg>
                  </span>
                  <span class="leading-none pt-[4px]">Verified User</span>
                </div>
                <div class="col-span-2  lg:order-3" x-text="item.date"></div>
              </div>
              <div class="space-y-[20px]">
                <h4 x-text="item.title" class="font-[700] text-[20px]"></h4>
                <p x-text="item.content" class=""></p>
                <button type="button" class="inline-flex items-center gap-[10px]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M15 10L14.014 9.836C13.9902 9.97919 13.9978 10.1259 14.0364 10.2658C14.075 10.4057 14.1436 10.5356 14.2374 10.6464C14.3312 10.7571 14.4481 10.8461 14.5797 10.9072C14.7114 10.9683 14.8548 10.9999 15 11V10ZM4 10V9C3.73478 9 3.48043 9.10536 3.29289 9.29289C3.10536 9.48043 3 9.73478 3 10H4ZM6 21H17.36V19H6V21ZM18.56 9H15V11H18.56V9ZM15.987 10.164L16.792 5.329L14.82 5L14.014 9.836L15.987 10.164ZM14.82 3H14.606V5H14.82V3ZM11.277 4.781L8.763 8.555L10.427 9.665L12.943 5.891L11.277 4.781ZM7.93 9H4V11H7.93V9ZM3 10V18H5V10H3ZM20.302 18.588L21.502 12.588L19.542 12.196L18.342 18.196L20.302 18.588ZM8.763 8.555C8.67165 8.69192 8.54692 8.80417 8.40178 8.88179C8.25665 8.95942 8.09459 9.00002 7.93 9V11C8.42387 11 8.91009 10.878 9.3455 10.6449C9.78092 10.4119 10.1521 10.0749 10.426 9.664L8.763 8.555ZM16.792 5.329C16.8398 5.04254 16.8246 4.74911 16.7475 4.46911C16.6704 4.18911 16.5333 3.92926 16.3456 3.70762C16.1579 3.48598 15.9242 3.30787 15.6608 3.18567C15.3973 3.06347 15.1104 3.00011 14.82 3V5L16.792 5.329ZM18.56 11C18.708 10.9999 18.8541 11.0327 18.9879 11.096C19.1217 11.1592 19.2397 11.2514 19.3336 11.3658C19.4274 11.4802 19.4947 11.614 19.5306 11.7576C19.5664 11.9012 19.571 12.0509 19.542 12.196L21.502 12.588C21.589 12.1528 21.5783 11.7038 21.4708 11.2733C21.3633 10.8427 21.1617 10.4414 20.8804 10.0982C20.599 9.75501 20.2451 9.4785 19.844 9.28859C19.443 9.09869 19.0048 9.00012 18.561 9L18.56 11ZM17.36 21C18.0536 21 18.7258 20.7597 19.2622 20.32C19.7986 19.8802 20.166 19.2682 20.302 18.588L18.342 18.196C18.2966 18.4229 18.174 18.6271 17.9949 18.7737C17.8158 18.9204 17.5914 19.0003 17.36 19V21ZM14.606 3C13.9475 3.00001 13.2993 3.16257 12.7187 3.47326C12.1382 3.78395 11.6423 4.23315 11.277 4.781L12.943 5.891C13.1256 5.61698 13.372 5.39228 13.6623 5.23685C13.9526 5.08142 14.2767 5.00006 14.606 5V3ZM6 19C5.73478 19 5.48043 18.8946 5.29289 18.7071C5.10536 18.5196 5 18.2652 5 18H3C3 18.7956 3.31607 19.5587 3.87868 20.1213C4.44129 20.6839 5.20435 21 6 21V19Z" fill="#606060"/>
                    <path d="M8 10V20" stroke="#606060" stroke-width="2"/>
                  </svg>
                  <span class="text-[#606060] leading-none pt-[4px]" x-text="`Helpful (${item.likes})`"></span>
                </button>
              </div>
            </div>
          </template> 
        </div>
        <div class="text-center">
          <button type="button" class="text-[#646464] underline cursor-pointer" @click="showMore">
            See <span x-text="visibleItems < reviewItems.length ? 'More' : 'Less'"></span>
          </button>
            <br>
            <br>
            <a href="<?=$base_url;?>/advancedxt/treatment" class="py-[10px] px-[20px] uppercase hidden md:block w-full max-w-[300px] bg-[#48D393] hover:bg-[#3CB77E] text-[18px] lg:text-[20px] text-white transition-all ease-in-out mx-auto rounded-[5px] font-[500]">RUSH MY ORDER</a>
        </div>
      </div>
    </div>
  </section>
  <section x-data="{
    faqItems: [
      {
        title: 'How does Penaril support real penis enlargement?',
        content: 'Penaril’s dual-action system, PEN-EX and N.O.V.A. Technology, works to increase blood flow and expand penile tissue. This process supports visible penis enlargement by helping the chambers hold more blood, creating lasting gains in both length and girth.',
      },
      {
        title: 'How long before I see penis enlargement results with Penaril?',
        content: 'Most users notice fuller erections and better blood flow within two weeks. With consistent use, visible penis growth starts around week three and continues building month after month.',
      },
      {
        title: 'Can Penaril permanently increase penis size?',
        content: 'Regular use promotes lasting tissue expansion, but like muscle, growth responds to consistency. Staying on Penaril keeps your size gains firm, thick, and full. Stopping may reduce fullness over time as circulation slows.',
      },
      {
        title: 'Is Penaril safe for daily penis enlargement use?',
        content: 'Yes. Penaril uses natural, scientifically tested ingredients such as L-Arginine, Long Jack, Fenugreek, and ZMA. The formula is stimulant-free, non-prescription, and produced in certified U.S. facilities that meet strict safety standards.',
      },
      {
        title: 'How is Penaril shipped for penis enlargement customers?',
        content: 'Every order ships in plain, discreet packaging with no brand names or product details visible. Your privacy is fully protected from checkout to delivery.',
      },
    ],
    openIndex: null,
    toggle(index) {
      this.openIndex = (this.openIndex === index) ? null : index;
    },
    isOpen(index) { return this.openIndex === index }
  }" 
  class="bg-[#262626] text-white py-[50px] lg:py-[100px] border-b border-[#FAFAFA]">
    <div class="container max-w-[1352px]">
      <div class="mb-[50px]">
        <h2 class="text-[50px] mb-[40px] lg:text-[80px] font-['Anton'] font-[400] tracking-[1px] leading-none">FAQ</h2>
        <div class="space-y-[20px]">
          <template x-for="(item, index) in faqItems" index="index">
            <div class="rounded-[10px] p-[10px] lg:p-[20px]" :class="isOpen(index) ? 'bg-[#0E7042]' : ''">
              <button 
                type="button" 
                class="flex w-full item-center gap-[10px] cursor-pointer"
                @click="toggle(index)"
              >
                <span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none">
                    <path d="M12 2.4043C17.523 2.4043 22 6.8813 22 12.4043C22 17.9273 17.523 22.4043 12 22.4043C6.477 22.4043 2 17.9273 2 12.4043C2 6.8813 6.477 2.4043 12 2.4043ZM12 16.4043C11.7348 16.4043 11.4804 16.5097 11.2929 16.6972C11.1054 16.8847 11 17.1391 11 17.4043C11 17.6695 11.1054 17.9239 11.2929 18.1114C11.4804 18.2989 11.7348 18.4043 12 18.4043C12.2652 18.4043 12.5196 18.2989 12.7071 18.1114C12.8946 17.9239 13 17.6695 13 17.4043C13 17.1391 12.8946 16.8847 12.7071 16.6972C12.5196 16.5097 12.2652 16.4043 12 16.4043ZM12 6.9043C11.0386 6.9043 10.1166 7.28622 9.43674 7.96603C8.75692 8.64585 8.375 9.56789 8.375 10.5293C8.375 10.7945 8.48036 11.0489 8.66789 11.2364C8.85543 11.4239 9.10978 11.5293 9.375 11.5293C9.64022 11.5293 9.89457 11.4239 10.0821 11.2364C10.2696 11.0489 10.375 10.7945 10.375 10.5293C10.3753 10.2343 10.4559 9.94502 10.6082 9.69238C10.7604 9.43975 10.9786 9.23331 11.2392 9.09522C11.4998 8.95712 11.7932 8.89257 12.0877 8.90849C12.3822 8.9244 12.6669 9.02019 12.9111 9.18557C13.1553 9.35095 13.35 9.57969 13.4741 9.84727C13.5982 10.1148 13.6472 10.4112 13.6157 10.7044C13.5843 10.9977 13.4736 11.2769 13.2955 11.5121C13.1175 11.7472 12.8788 11.9295 12.605 12.0393C11.929 12.3093 11 13.0013 11 14.1543V14.4043C11 14.6695 11.1054 14.9239 11.2929 15.1114C11.4804 15.2989 11.7348 15.4043 12 15.4043C12.2652 15.4043 12.5196 15.2989 12.7071 15.1114C12.8946 14.9239 13 14.6695 13 14.4043C13 14.1603 13.05 14.0383 13.261 13.9343L13.348 13.8943C14.1288 13.5802 14.776 13.0043 15.1787 12.2652C15.5814 11.5262 15.7145 10.6701 15.5551 9.84368C15.3958 9.01728 14.9539 8.27206 14.3052 7.73577C13.6566 7.19948 12.8416 6.90552 12 6.9043Z" fill="#FAFAFA"/>
                  </svg>
                </span>
                <span x-text="item.title" class="text-start text-[18px] lg:text-[20px]  font-medium leading-tight"></span>
                  <span class="ms-auto relative w-[24px] h-[25px]">
  <!-- PLUS ICON -->
  <svg
          x-show="!isOpen(index)"
          x-transition:enter="transition-transform ease-out duration-300"
          x-transition:enter-start="rotate-90 opacity-0"
          x-transition:enter-end="rotate-0 opacity-100"
          x-transition:leave="transition-transform ease-in duration-200"
          x-transition:leave-start="rotate-0 opacity-100"
          x-transition:leave-end="rotate-90 opacity-0"
          xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none"
          class="absolute top-0 left-0"
  >
    <path d="M19 13.5H13V19.5H11V13.5H5V11.5H11V5.5H13V11.5H19V13.5Z" fill="#FAFAFA"/>
  </svg>

                      <!-- MINUS ICON -->
  <svg
          x-show="isOpen(index)"
          x-transition:enter="transition-transform ease-out duration-300"
          x-transition:enter-start="rotate-90 opacity-0"
          x-transition:enter-end="rotate-0 opacity-100"
          x-transition:leave="transition-transform ease-in duration-200"
          x-transition:leave-start="rotate-0 opacity-100"
          x-transition:leave-end="rotate-90 opacity-0"
          xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none"
          class="absolute top-0 left-0"
  >
    <path d="M19 11.5H5V13.5H19V11.5Z" fill="#FAFAFA"/>
  </svg>
</span>
              </button>
              <div 
                x-show="isOpen(index)"
                class="pt-[10px] ps-[34px] "
              >
                <p x-text="item.content" class="text-[16px] lg:text-[18px] font-[300]"></p>
              </div>
            </div>
          </template>
        </div>
      </div>
      <div class="rounded-[5px] border border-[#FAFAFA] p-[10px] md:p-[13px]">
        <p class="md:text-center text-[10px] lg:text-[12px] font-[400]">† Disclaimer: These statements have not been evaluated by the Food and Drug Administration. These products are not intended to diagnose, treat, cure or prevent any disease. Product results may vary from person to person</p>
      </div>
    </div>
  </section>
</main>

<div
        x-data="ageVerificationModal()"
        x-init="$nextTick(() => showModal())"
        x-show="open"
        class="fixed inset-0 backdrop-blur-sm bg-black/30 flex items-center justify-center z-50"
>
    <div
            @click.away="/* prevent closing */"
            class="bg-white rounded-[20px] px-5 py-12 max-w-[390px] md:max-w-[450px] w-full text-center"
    >
        <h1 class="text-[#030303] text-4xl tracking-tight font-bold">
            Are you 18+?
        </h1>
        <h2 class="text-2xl text-[#030303] tracking-tight font-medium my-5">Mature Content</h2>
        <p class="text-center text-base text-[#8D8D91] mb-5">
            This page is restricted to individuals aged 18 and <br class="hidden md:inline-block"> above.
        </p>

        <div class="flex justify-center space-x-2 mb-8 px-7">
            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;"
                       >
                    Month
                </label>
                <select
                        x-model="birthMonth"
                        @change="updateDays()"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;
                >
                    <option value="">MM</option>
                    <template x-for="(monthName, index) in monthNames" :key="index">
                        <option :value="index + 1" x-text="monthName"></option>
                    </template>
                </select>
            </div>

            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;">
                    Day
                </label>
                <select
                        x-model="birthDay"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;"
                >
                    <option value="">DD</option>
                    <template x-for="d in daysInMonth" :key="d">
                        <option x-text="String(d).padStart(2, '0')" :value="String(d).padStart(2, '0')"></option>
                    </template>
                </select>
            </div>

            <div style="position:relative; width:100%">
                <label
                        style="position:absolute!important;top:-10px!important;left:50%!important;transform:translateX(-50%)!important;font-size:12px!important;background:#fff!important;padding:0 10px!important;">
                    Year
                </label>
                <select
                        x-model="birthYear"
                        @change="updateDays()"
                        style="border-radius:8px!important;width:100%!important;border:1px solid #8D8D91!important;padding:10px!important;font-size:16px!important;
                >
                    <option value="">YYYY</option>
                    <template x-for="y in years" :key="y">
                        <option x-text="y" :value="y"></option>
                    </template>
                </select>
            </div>
        </div>

        <button
                @click="verifyAge()"
                class=" text-base text-white py-3 bg-[#030303] mb-5 w-full cursor-pointer rounded-full">
            Enter Site
        </button>
        <a href="https://www.google.com/search?q=penaril"
           class="text-base text-[#A3A3A3]">
            I’m not 18
        </a>
    </div>
</div>
<script>
    function ageVerificationModal() {
        return {
            open: false,
            birthMonth: '',
            birthDay: '',
            birthYear: '',
            daysInMonth: [],
            years: [],
            monthNames: [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul',
                'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
            ],

            showModal() {
                this.open = true;
                const today = new Date();
                const currentYear = today.getFullYear();

                this.years = Array.from({ length: 101 }, (_, i) => currentYear - i);

                const defaultYear = currentYear - 18;

                this.birthYear = defaultYear;
                this.birthMonth = today.getMonth() + 1;  // number

                this.updateDays(); // generate daysInMonth based on birthMonth and birthYear

                // Now set birthDay after daysInMonth exists
                let day = String(today.getDate()).padStart(2, '0');
                if (parseInt(day) > this.daysInMonth.length) {
                    day = String(this.daysInMonth.length).padStart(2, '0');
                }
                this.birthDay = day;
            },

            updateDays() {
                let month = parseInt(this.birthMonth);

                if (!month) {
                    this.daysInMonth = Array.from({ length: 31 }, (_, i) => i + 1);
                    return;
                }

                const year = parseInt(this.birthYear) || new Date().getFullYear();
                const days = new Date(year, month, 0).getDate();

                this.daysInMonth = Array.from({ length: days }, (_, i) => i + 1);

                if (parseInt(this.birthDay) > days) {
                    this.birthDay = '';  // reset to empty so placeholder "DD" shows
                }
            },

            verifyAge() {
                if (!this.birthMonth || !this.birthDay || !this.birthYear) {
                    alert('Please select complete date of birth.');
                    return;
                }
                const birthDate = new Date(this.birthYear, this.birthMonth - 1, this.birthDay);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }

                if (age >= 18) {
                    this.open = false;
                } else {
                    alert('You must be at least 18 years old to enter this site.');
                }
            }
        }
    }
</script>