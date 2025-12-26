<?php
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
    // Header Settings
    'no_header_bottom' => true,
];
$base_url = Yii::$app->urlManager->baseUrl;
$image_path = $base_url.'/images/advancedxt';
?>
<main class="font-roboto text-[#262626] relative">
  <!-- Section 1 -->
  <section class="pt-[50px] pb-[90px]">
    <div class="container max-w-[482px]">
      <ul class="mb-[30px] text-[16px] lg:text-[18px] flex justify-center gap-[10px]">
        <li class="flex items-center justify-between gap-[10px]  font-[600] leading-none">
          <a href="<?=$base_url;?>/advancedxt/treatment" class="">Your Treatment</a>
          <span class="">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1569 12.711L4.49994 18.368L3.08594 16.954L8.03594 12.004L3.08594 7.054L4.49994 5.64L10.1569 11.297C10.3444 11.4845 10.4497 11.7388 10.4497 12.004C10.4497 12.2692 10.3444 12.5235 10.1569 12.711Z" fill="#262626"/>
            </svg>
          </span>
        </li>
        <li class="flex items-center justify-between gap-[10px] not-last-of-type:font-[600] leading-none">
          <span class="text-[#CECECE]">Your Info</span>
          <span class="">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="24" viewBox="0 0 12 24" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1569 12.711L4.49994 18.368L3.08594 16.954L8.03594 12.004L3.08594 7.054L4.49994 5.64L10.1569 11.297C10.3444 11.4845 10.4497 11.7388 10.4497 12.004C10.4497 12.2692 10.3444 12.5235 10.1569 12.711Z" fill="#CECECE"/>
            </svg>
          </span>
        </li>
        <li class="flex items-center justify-between gap-[10px] font-[600] leading-none">
          <span class="text-[#CECECE]">Your Order</span>
        </li>
      </ul>
      <picture class="w-[320px] mx-auto block mb-[30px] max-w-full">
        <source srcset="<?=$image_path;?>/seals.webp" type="image/webp">
        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/seals.png" alt="" class="transition-transform duration-1000" width="320" height="131">
      </picture>
      <div class="">
        <picture class="w-[174px] block mb-[10px] max-w-full">
          <source srcset="<?=$image_path;?>/logo.webp" type="image/webp">
          <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/logo.png" alt="" class="transition-transform duration-1000" width="174" height="36">
        </picture>
        <h3 class=" text-[18px] font-[600]">Advanced Penis Enlargement Treatment</h3>
        <p class="mb-[10px] font-[600] text-[#DB3E4D]">$31/Bottle (Under $1.04 per capsule)</p>
        <hr class="my-[10px] border-[#AEAEAE]">
        <div class="flex flex-row lg:flex-col items-center lg:items-start gap-[10px] lg:gap-[5px] mb-[20px]">
          <img src="/images/advancedxt/icon-stars.png" class="inline-block" alt="" width="108" height="21">
          <h4 class="lg:text-[24px]">(4.9 out of 5)</h4>
        </div>
        <ul class="space-y-[10px] *:flex *:items-start  *:md:items-center *:gap-[10px] leading-tight mb-[30px]">
          <li>
            <span class="">
              <picture class="w-[19px] block">
                <source srcset="<?=$image_path;?>/icons/check.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/check.png" alt="" class="transition-transform duration-1000" width="19" height="19">
              </picture>
            </span>
            <span class="">Improves blood flow for stronger, harder erections</span>
          </li>
          <li>
            <span class="">
              <picture class="w-[19px] block">
                <source srcset="<?=$image_path;?>/icons/check.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/check.png" alt="" class="transition-transform duration-1000" width="19" height="19">
              </picture>
            </span>
            <span class="">Daily use keeps your body ready anytime</span>
          </li>
          <li>
            <span class="">
              <picture class="w-[19px] block">
                <source srcset="<?=$image_path;?>/icons/check.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/check.png" alt="" class="transition-transform duration-1000" width="19" height="19">
              </picture>
            </span>
            <span class="">Increases erection size and hardness</span>
          </li>
          <li>
            <span class="">
              <picture class="w-[19px] block">
                <source srcset="<?=$image_path;?>/icons/check.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/check.png" alt="" class="transition-transform duration-1000" width="19" height="19">
              </picture>
            </span>
            <span class="">Clinically dosed enlargement ingredients</span>
          </li>
          <li>
            <span class="">
              <picture class="w-[19px] block">
                <source srcset="<?=$image_path;?>/icons/check.webp" type="image/webp">
                <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/icons/check.png" alt="" class="transition-transform duration-1000" width="19" height="19">
              </picture>
            </span>
            <span class="">Trusted by thousands for real daily results</span>
          </li>
        </ul>
        <h5 class="font-[600] text-[20px] mb-[5px]">90-Day Guarantee – No Questions Asked</h5>
        <p class="mb-[30px]">Premium quality. Discreet delivery. Real performance that lasts.</p>
        <a href="<?=$base_url;?>/advancedxt/info" class="py-[10px] px-[20px] uppercase block w-full bg-[#CD0101] hover:bg-[#bb1919] text-[18px] lg:text-[20px] text-white transition-all ease-in-out rounded-[5px] font-[500] text-center">CONTINUE</a>
      </div>
    </div>
  </section>
  <!-- Section 2 -->
  <section class="">
    <div class="bg-[#262626] text-white py-[30px] relative">
      <div class="container max-w-[1352px]">
        <div class="absolute rounded-full overflow-hidden bg-[#262626] size-[65px] flex justify-center items-center top-[-40px] left-1/2 -translate-x-1/2">
          <svg xmlns="http://www.w3.org/2000/svg" width="37" height="36" viewBox="0 0 37 36" fill="none">
            <path d="M34.8615 15.164C34.8615 14.3778 34.5491 13.6237 33.9932 13.0677C33.4372 12.5118 32.6831 12.1994 31.8968 12.1994H22.5286L23.9516 5.42521C23.9813 5.27698 23.9961 5.11393 23.9961 4.95087C23.9961 4.34312 23.7441 3.77984 23.3439 3.37961L21.7726 1.82318L12.019 11.5768C11.4705 12.1253 11.1444 12.8664 11.1444 13.6817V28.5049C11.1444 29.2912 11.4567 30.0452 12.0127 30.6012C12.5687 31.1572 13.3228 31.4695 14.109 31.4695H27.4499C28.6802 31.4695 29.7327 30.7284 30.1774 29.6611L34.654 19.2108C34.7874 18.8698 34.8615 18.5141 34.8615 18.1287V15.164ZM2.25049 31.4695H8.17976V13.6817H2.25049V31.4695Z" fill="white"/>
          </svg>
        </div>
        <h2 class="text-[50px] lg:text-[60px] font-['Anton'] font-[400] tracking-[1px] leading-none text-center uppercase">OUR GUARANTEE</h2>
      </div>
    </div>
    <div class="py-[50px]">
      <div class="container max-w-[982px]">
        <div class="flex justify-between flex-col lg:items-center lg:flex-row lg:gap-[40px]">
          <picture class="max-w-[235px] flex-[0_0_235px] mx-auto block">
            <source srcset="<?=$image_path;?>/seal.webp" type="image/webp">
            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/seal.png" alt="" class="transition-transform duration-1000" width="235" height="197">
          </picture>
          <div class="lg:text-[18px]">
            <h3 class="font-[700] text-[24px] mb-[10px] leading-snug">100% industry best, iron-clad 100% money back guarantee!</h3>
            <p class="mb-[10px]">Experience real penis enlargement with Penaril. If you don’t see visible gains in size, thickness, or performance, contact us and we’ll refund your money.</p>
            <p>No excuses. No delays.<br>You keep your results or you get your money back</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>