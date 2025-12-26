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
    // Header Settings
        'no_header_bottom' => true,
];
$base_url = Yii::$app->urlManager->baseUrl;
$image_path = $base_url.'/images/advancedxt';
$next_page = '/advancedxt/order';
?>
    <a id="nextPageLink" href="<?= $next_page ?>" class="d-none"></a>
    <main class="font-roboto text-[#262626] relative">
        <!-- Section 1 -->
        <section class="py-[50px]">
            <div class="container max-w-[962px]">
                <ul class="mb-[50px] text-[16px] lg:text-[18px] flex justify-center gap-[10px]">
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
                    <li class="flex items-center justify-between gap-[10px] font-[600] leading-none">
                        <span class="text-[#CECECE]">Your Order</span>
                    </li>
                </ul>
                <div class="grid lg:grid-cols-2 gap-[30px] lg:gap-[60px] xl:gap-[80px]">
                    <div class="bg-[#F5F5F5] rounded-[10px] py-[40px] px-[20px] lg:px-[30px]">
                        <div class="text-center font-bold text-3xl mb-4">
                            GET STARTED BELOW
                        </div>
                        <h2 class="mb-[20px] text-center font-[600] text-[18px] lg:text-[20px] leading-snug">Join the 86,000+ men who have added MASSIVE size with:</h2>
                        <picture class="w-[174px] block mb-[20px] mx-auto max-w-full">
                            <source srcset="<?=$image_path;?>/logo.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/logo.png" alt="" class="transition-transform duration-1000" width="174" height="36">
                        </picture>
                        <hr class="my-[20px] border-[#AEAEAE]">
                        <div class="space-y-[25px]">
                            <div class="">
                                <div class="flex items-center mb-[20px] gap-[20px]">
                                    <picture class="w-[64px] flex-[0_0_64px] max-w-full">
                                        <source srcset="<?=$image_path;?>/avatar1.webp" type="image/webp">
                                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/avatar1.png" alt="" class="transition-transform duration-1000" width="64" height="64">
                                    </picture>
                                    <div class="flex-grow">
                                        <h4 class="font-[600] mb-[5px] leading-none">John M., 43 – Austin, TX</h4>
                                        <img src="/images/advancedxt/icon-stars.png" class="inline-block mb-[5px]" alt="" width="108" height="21">
                                        <div class="flex items-center gap-[5px] text-[14px] text-[#0E7042]">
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
                                <h3 class="mb-[5px] font-[600]">"Feels Like I’m 25 Again!"</h3>
                                <p class="leading-snug text-[14px]">"After just a couple of weeks on Penaril Advanced XT, I noticed a serious boost in my libido. erection quality, drive, and yes.....MY SIZE. It's HUGE now. My confidence skyrocketed and my stamina in the bedroom has been incredible. My wife keeps asking what changed—I just tell her it’s the new me. This product delivered beyond my expectations."</p>
                            </div>
                            <div class="">
                                <div class="flex items-center mb-[20px] gap-[20px]">
                                    <picture class="w-[64px] flex-[0_0_64px] max-w-full">
                                        <source srcset="<?=$image_path;?>/avatar2.webp" type="image/webp">
                                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/avatar2.png" alt="" class="transition-transform duration-1000" width="64" height="64">
                                    </picture>
                                    <div class="flex-grow">
                                        <h4 class="font-[600] mb-[5px] leading-none">Robert T., 51 - Cleveland, OH</h4>
                                        <img src="/images/advancedxt/icon-stars.png" class="inline-block mb-[5px]" alt="" width="108" height="21">
                                        <div class="flex items-center gap-[5px] text-[14px] text-[#0E7042]">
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
                                <h3 class="mb-[5px] font-[600]">"Total Game-Changer for Men Over 50!"</h3>
                                <p class="leading-snug text-[14px]">"I’d been feeling like my best days were behind me, but Penaril Advanced XT turned that around fast. My size, erection hardness, and overall sex drive are back stronger than ever. I feel more alive, more focused, and honestly like I did twenty years ago. Couldn’t be happier with the results."</p>
                            </div>
                        </div>
                        <hr class="my-[25px] border-[#AEAEAE]">
                        <div class="mb-10">
                            <?php echo $this->render('/components/lead-gen2',['model'=>$model])?>

                        </div>
                        <picture class="block mx-auto max-w-full">
                            <source srcset="<?=$image_path;?>/secure.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="<?=$image_path;?>/secure.png" alt="" class="transition-transform duration-1000 max-w-full" width="420" height="32">
                        </picture>
                    </div>
                    <div class="flex flex-col gap-[30px]">
                        <div class="lg:order-2 bg-[#F5F5F5] rounded-[10px] p-[20px] lg:px-[30px]">
                            <img src="/images/advancedxt/icon-stars.png" class="inline-block mb-[20px]" alt="" width="108" height="21">
                            <h6 class="font-[600] lg:text-[18px] mb-[15px]">Im BIGGER than ever! This is the real deal.</h6>
                            <div class="flex items-center gap-[8px] text-[14px] lg:col-span-2  lg:order-4">
              <span class="size-[17px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18" fill="none">
                  <path d="M7.75618 9.33656L6.7291 8.32718C6.59924 8.19732 6.43703 8.13239 6.24248 8.13239C6.04792 8.13239 5.87957 8.20323 5.73744 8.34489C5.60757 8.47475 5.54264 8.64003 5.54264 8.84073C5.54264 9.04142 5.60757 9.2067 5.73744 9.33656L7.26035 10.8595C7.40202 11.0011 7.5673 11.072 7.75618 11.072C7.94507 11.072 8.11035 11.0011 8.25202 10.8595L11.2624 7.84906C11.4041 7.70739 11.4719 7.54211 11.4657 7.35323C11.4596 7.16434 11.3918 6.99906 11.2624 6.85739C11.1208 6.71573 10.9527 6.64206 10.7581 6.63639C10.5635 6.63073 10.3952 6.69849 10.2531 6.83968L7.75618 9.33656ZM5.77285 15.747L4.74577 14.0116L2.79785 13.5866C2.62077 13.5511 2.4791 13.4598 2.37285 13.3124C2.2666 13.1651 2.22528 13.0027 2.24889 12.8251L2.44368 10.8241L1.11556 9.30114C0.997504 9.17128 0.938477 9.01781 0.938477 8.84073C0.938477 8.66364 0.997504 8.51017 1.11556 8.38031L2.44368 6.85739L2.24889 4.85635C2.22528 4.67927 2.2666 4.51682 2.37285 4.36902C2.4791 4.22121 2.62077 4.12984 2.79785 4.09489L4.74577 3.66989L5.77285 1.93448C5.8673 1.781 5.99716 1.67759 6.16243 1.62423C6.32771 1.57086 6.49299 1.57984 6.65827 1.65114L8.49993 2.43031L10.3416 1.65114C10.5069 1.58031 10.6722 1.57134 10.8374 1.62423C11.0027 1.67711 11.1326 1.78053 11.227 1.93448L12.2541 3.66989L14.202 4.09489C14.3791 4.13031 14.5208 4.22192 14.627 4.36973C14.7333 4.51753 14.7746 4.67974 14.751 4.85635L14.5562 6.85739L15.8843 8.38031C16.0024 8.51017 16.0614 8.66364 16.0614 8.84073C16.0614 9.01781 16.0024 9.17128 15.8843 9.30114L14.5562 10.8241L14.751 12.8251C14.7746 13.0022 14.7333 13.1646 14.627 13.3124C14.5208 13.4602 14.3791 13.5516 14.202 13.5866L12.2541 14.0116L11.227 15.747C11.1326 15.9004 11.0027 16.0039 10.8374 16.0572C10.6722 16.1106 10.5069 16.1016 10.3416 16.0303L8.49993 15.2511L6.65827 16.0303C6.49299 16.1011 6.32771 16.1101 6.16243 16.0572C5.99716 16.0043 5.8673 15.9009 5.77285 15.747Z" fill="#262626"/>
                </svg>
              </span>
                                <span class="leading-none pt-[4px]">Verified User</span>
                            </div>
                        </div>
                        <div class="lg:order-1">
                            <ul class="space-y-[20px]">
                                <li class="flex gap-[15px] items-center">
                                    <div class="flex-[0_0_51px] size-[51px] bg-[#F5EDA0] rounded-full flex justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                            <mask id="mask0_8031_4131" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="6" y="1" width="19" height="29">
                                                <path d="M22.1457 9.37927H9.11907C8.77358 9.37927 8.44224 9.49553 8.19795 9.70246C7.95365 9.90939 7.81641 10.1901 7.81641 10.4827V27.0342C7.81641 27.3268 7.95365 27.6075 8.19795 27.8144C8.44224 28.0214 8.77358 28.1376 9.11907 28.1376H22.1457C22.4912 28.1376 22.8225 28.0214 23.0668 27.8144C23.3111 27.6075 23.4484 27.3268 23.4484 27.0342V10.4827C23.4484 10.1901 23.3111 9.90939 23.0668 9.70246C22.8225 9.49553 22.4912 9.37927 22.1457 9.37927Z" fill="white" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                                                <path d="M7.81641 9.77002V13.678M23.4484 9.77002V13.678" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M20.8432 2.60535H10.4219V6.51334H20.8432V2.60535Z" fill="white" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                                            </mask>
                                            <g mask="url(#mask0_8031_4131)">
                                                <path d="M0 0H31.2639V31.2639H0V0Z" fill="#4C5F75"/>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="text-[18px] font-[600]">Guaranteed & Proven Results</h5>
                                        <p class="text-[#A9A9A9] leading-snug">Increases erection size and hardness</p>
                                    </div>
                                </li>
                                <li class="flex gap-[15px] items-center">
                                    <div class="flex-[0_0_51px] size-[51px] bg-[#FCE0CA] rounded-full flex justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="29" height="33" viewBox="0 0 29 33" fill="none">
                                            <g clip-path="url(#clip0_8031_4146)">
                                                <path d="M8.81191 11.2488L9.00083 11.2321C9.0693 11.2246 9.13479 11.1993 9.19109 11.1585L9.18974 11.1599C9.37056 11.8016 9.59186 12.4767 9.86849 13.1837C10.2234 14.1089 10.5729 14.8687 10.9642 15.6021L10.9102 15.491C10.8778 15.9966 10.8387 16.5162 10.7874 17.019C10.7645 17.3156 10.706 17.6081 10.6134 17.89L10.6201 17.865C10.6039 17.8719 10.581 20.7542 10.581 20.7542C10.5819 21.6485 10.8749 22.5164 11.4129 23.2185C11.9508 23.9207 12.7024 24.4162 13.5469 24.6256L13.5739 24.6312C13.6108 24.5304 13.6767 24.4437 13.7628 24.3827C13.8489 24.3216 13.9511 24.2891 14.0557 24.2895H14.8302C14.9336 24.2909 15.0344 24.3237 15.1198 24.3837C15.2053 24.4437 15.2716 24.5284 15.3106 24.627L15.3119 24.6312C16.1635 24.4278 16.9236 23.9347 17.4694 23.2318C18.0152 22.5288 18.3147 21.6569 18.3197 20.757C18.3197 20.757 18.2725 17.8858 18.2482 17.8663C18.1665 17.5982 18.1114 17.3222 18.0836 17.0426L18.0823 17.0218C18.035 16.5162 18.004 16.0091 17.9595 15.4938C18.2928 14.8743 18.6423 14.1158 18.9499 13.3338L19.0012 13.1865C19.2778 12.4795 19.4924 11.8058 19.6799 11.1626C19.7355 11.203 19.8 11.2283 19.8675 11.2363H19.8689L20.0591 11.2529C20.2885 11.2779 20.4909 11.0835 20.5098 10.782L20.7149 8.0997V8.09693C20.7148 7.98899 20.6765 7.88478 20.6073 7.80375C20.538 7.72273 20.4424 7.67042 20.3384 7.65659H20.3128C20.4943 6.2599 20.383 4.83939 19.9862 3.49073L20.0038 3.56157C19.6232 2.69162 19.0443 1.92902 18.3163 1.33849C17.5883 0.74796 16.7327 0.346931 15.822 0.169434L15.7869 0.163878C15.3453 0.073754 14.8971 0.0217145 14.447 0.00830078H14.4186C13.9478 0.0170655 13.4788 0.0719502 13.018 0.172212L13.0666 0.163878C12.1566 0.338336 11.3003 0.734373 10.5693 1.31892C9.83834 1.90347 9.25381 2.65956 8.86454 3.52407L8.8497 3.56157C8.46133 4.9054 8.35779 6.31941 8.54608 7.70798L8.54069 7.65659C8.43642 7.6682 8.33997 7.71897 8.26977 7.79917C8.19957 7.87938 8.16054 7.98341 8.16016 8.09137V8.10109L8.36526 10.7834C8.38416 11.0918 8.58926 11.2779 8.81056 11.2529L8.81191 11.2488Z" fill="#4C5F75"/>
                                                <path d="M28.8978 29.0014C28.8033 24.7786 28.3931 23.8229 28.1718 23.1756C28.0841 22.9158 28.0126 21.16 25.195 20.021C23.4678 19.3209 21.2386 19.307 19.3522 18.486V20.7697C19.3507 21.9405 18.9535 23.0744 18.2286 23.9767C17.5038 24.879 16.4965 25.4935 15.3796 25.7148L15.3485 25.7204C15.3283 25.8436 15.2667 25.9556 15.1745 26.0368C15.0822 26.118 14.9652 26.1634 14.8438 26.1649H14.8196V27.8873C14.8196 28.6956 15.1315 29.4708 15.6867 30.0423C16.2419 30.6139 16.9949 30.935 17.7801 30.935C18.5653 30.935 19.3183 30.6139 19.8736 30.0423C20.4288 29.4708 20.7407 28.6956 20.7407 27.8873V26.6844C20.3332 26.6229 19.9617 26.4097 19.6965 26.0853C19.4313 25.7609 19.2908 25.3476 19.3016 24.9238C19.3123 24.4999 19.4736 24.0948 19.755 23.7851C20.0363 23.4754 20.4181 23.2826 20.8282 23.2431C21.2383 23.2036 21.6482 23.3202 21.9805 23.5708C22.3127 23.8215 22.5442 24.1887 22.6311 24.6032C22.7181 25.0176 22.6545 25.4505 22.4523 25.8199C22.2502 26.1894 21.9235 26.4697 21.5341 26.608L21.522 26.6121V27.9526C21.522 28.9746 21.1276 29.9547 20.4256 30.6773C19.7236 31.4 18.7715 31.8059 17.7788 31.8059C16.786 31.8059 15.8339 31.4 15.1319 30.6773C14.4299 29.9547 14.0356 28.9746 14.0356 27.9526V27.8832V27.8859V26.1482C13.9199 26.1403 13.8103 26.0924 13.7245 26.0122C13.6388 25.932 13.5819 25.8242 13.5633 25.7065V25.7037C12.4453 25.4842 11.4364 24.8714 10.7091 23.9702C9.98192 23.0691 9.58174 21.9356 9.57716 20.7641V18.4624C7.68261 19.3 5.43991 19.3167 3.70324 20.0182C0.877613 21.1558 0.812842 22.9075 0.726481 23.1714C0.510578 23.8215 0.0949644 24.773 0.000506837 28.9986C-0.0156859 29.5542 0.000506912 30.4057 1.62788 31.1503C5.17139 32.581 9.73639 33.0255 14.2366 33.345H14.6684C19.1781 33.0283 23.7363 32.5852 27.2772 31.1503C28.8978 30.4099 28.9126 29.5626 28.8978 29.0014ZM9.08733 27.2789H7.40598V29.0166H6.20502V27.2845H4.52368V26.0482H6.20502V24.3174H7.40598V26.0482H9.08733V27.2789Z" fill="#4C5F75"/>
                                                <path d="M21.8944 24.9548C21.8942 24.707 21.7984 24.4679 21.6281 24.2927C21.4577 24.1176 21.2267 24.0192 20.9859 24.0193C20.7451 24.0194 20.5142 24.1179 20.344 24.2932C20.1738 24.4685 20.0781 24.7063 20.0781 24.9541C20.0781 25.202 20.1738 25.4397 20.344 25.6151C20.5142 25.7904 20.7451 25.8889 20.9859 25.889C21.2267 25.8891 21.4577 25.7907 21.6281 25.6155C21.7984 25.4404 21.8942 25.2027 21.8944 24.9548Z" fill="#4C5F75"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_8031_4146">
                                                    <rect width="28.754" height="32.8617" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="text-[18px] font-[600]">Advanced Formulation</h5>
                                        <p class="text-[#A9A9A9] leading-snug">Clinically dosed ingredients for peak erection size</p>
                                    </div>
                                </li>
                                <li class="flex gap-[15px] items-center">
                                    <div class="flex-[0_0_51px] size-[51px] bg-[#E0EAF4] rounded-full flex justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="26" viewBox="0 0 32 26" fill="none">
                                            <g clip-path="url(#clip0_8031_4157)">
                                                <path d="M3.12639 4.68962C3.12639 2.96522 4.52838 1.56323 6.25278 1.56323H20.3216C22.046 1.56323 23.4479 2.96522 23.4479 4.68962V6.25282H25.9246C26.7551 6.25282 27.5513 6.58011 28.1375 7.16631L30.3504 9.37921C30.9366 9.96541 31.2639 10.7617 31.2639 11.5921V18.7584C31.2639 20.4828 29.8619 21.8848 28.1375 21.8848H27.9763C27.4683 23.6873 25.8074 25.0112 23.8387 25.0112C21.8701 25.0112 20.2141 23.6873 19.7012 21.8848H14.6892C14.1811 23.6873 12.5202 25.0112 10.5516 25.0112C8.58292 25.0112 6.92691 23.6873 6.41399 21.8848H6.25278C4.52838 21.8848 3.12639 20.4828 3.12639 18.7584V16.4136H1.1724C0.522694 16.4136 0 15.8909 0 15.2412C0 14.5915 0.522694 14.0688 1.1724 14.0688H6.64358C7.29329 14.0688 7.81598 13.5461 7.81598 12.8964C7.81598 12.2467 7.29329 11.724 6.64358 11.724H1.1724C0.522694 11.724 0 11.2013 0 10.5516C0 9.90191 0.522694 9.37921 1.1724 9.37921H9.76998C10.4197 9.37921 10.9424 8.85652 10.9424 8.20682C10.9424 7.55711 10.4197 7.03442 9.76998 7.03442H1.1724C0.522694 7.03442 0 6.51173 0 5.86202C0 5.21232 0.522694 4.68962 1.1724 4.68962H3.12639ZM28.1375 14.0688V11.5921L25.9246 9.37921H23.4479V14.0688H28.1375ZM12.5056 20.7124C12.5056 20.1942 12.2997 19.6971 11.9333 19.3307C11.5668 18.9643 11.0698 18.7584 10.5516 18.7584C10.0333 18.7584 9.53634 18.9643 9.16989 19.3307C8.80345 19.6971 8.59758 20.1942 8.59758 20.7124C8.59758 21.2306 8.80345 21.7276 9.16989 22.0941C9.53634 22.4605 10.0333 22.6664 10.5516 22.6664C11.0698 22.6664 11.5668 22.4605 11.9333 22.0941C12.2997 21.7276 12.5056 21.2306 12.5056 20.7124ZM23.8387 22.6664C24.357 22.6664 24.854 22.4605 25.2204 22.0941C25.5869 21.7276 25.7927 21.2306 25.7927 20.7124C25.7927 20.1942 25.5869 19.6971 25.2204 19.3307C24.854 18.9643 24.357 18.7584 23.8387 18.7584C23.3205 18.7584 22.8235 18.9643 22.4571 19.3307C22.0906 19.6971 21.8847 20.1942 21.8847 20.7124C21.8847 21.2306 22.0906 21.7276 22.4571 22.0941C22.8235 22.4605 23.3205 22.6664 23.8387 22.6664Z" fill="#4C5F75"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_8031_4157">
                                                    <rect width="31.2639" height="25.0111" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="flex-grow">
                                        <h5 class="text-[18px] font-[600]">Free Shipping</h5>
                                        <p class="text-[#A9A9A9] leading-snug">Fast, discreet shipping delivered right to your door.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php
$this->registerJsFile(Url::to(['/js/order.js']), ['depends' => 'yii\web\JqueryAsset']);
$this->registerJsFile(Url::to(['/js/cleave.js']), ['depends' => 'yii\web\JqueryAsset']);

$this->registerJs(<<<JS
$(document).ready(function(){
    
    var cleavePhone = new Cleave('#leadgenform-phone', {
        delimiters: ['(', ') ', '-'],
        blocks: [0, 3, 3, 4],
        numericOnly: true
    });

});
JS
);
?>