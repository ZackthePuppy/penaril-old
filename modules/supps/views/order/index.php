<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order | Penaril';
$this->params['layout'] = 'penarilsms';


$next_page = '/penaril/upsell'

?>
    <div class="font-montserrat text-black" x-cloak>
        <!-- SECTION 1 -->
        <div class="container max-w-[1200px] py-10 mb-20">
            <p class="font-bebas font-bold text-[40px] leading-8 text-center uppercase">Order Penaril Below</p>
            <div class="grid place-items-center lg:grid-cols-2 md:pt-16">
                <div class="grid items-center">
                    <picture>
                        <source srcset="/images/sms/hero_img.webp" type="image/webp">
                        <img src="/images/sms/hero_img.png" alt="">
                    </picture>
                </div>
                <div class="flex flex-col justify-center">
                    <div class="flex flex-col text-center -tracking-wide w-full px-4 container">
                        <div class="text-left mb-10">
                            <div class="flex mt-2 items-center space-x-2 mb-3">
                                <img src="/images/sms/check.png" alt="bullet point"  class="size-5 self-start mt-1">
                                <p class="font-normal text-lg">Increase Erection Size</p>
                            </div>
                            <div class="flex mt-2 items-center space-x-2 mb-3">
                                <img src="/images/sms/check.png" alt="bullet point"  class="size-5 self-start mt-1">
                                <p class="font-normal text-lg">Increase Erection Hardness</p>
                            </div>
                            <div class="flex mt-2 items-center space-x-2 mb-3">
                                <img src="/images/sms/check.png" alt="bullet point" class="size-5 self-start mt-1">
                                <p class="font-normal text-lg">Improve Erection Quality</p>
                            </div>
                            <div class="flex mt-2 items-center space-x-2 mb-3">
                                <img src="/images/sms/check.png" alt="bullet point"  class="size-5 self-start mt-1">
                                <p class="font-normal text-lg">Improve Sexual Performance</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <p class="font-bold leading-8 text-center text-xl md:text-2xl mb-5">Get Started Today with Penaril</p>
                        <div class="flex justify-around">
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-[#CAA649]">
                                    <path d="M3.375 4.5C2.339 4.5 1.5 5.34 1.5 6.375V13.5h12V6.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM13.5 15h-12v2.625c0 1.035.84 1.875 1.875 1.875h.375a3 3 0 1 1 6 0h3a.75.75 0 0 0 .75-.75V15Z" />
                                    <path d="M8.25 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0ZM15.75 6.75a.75.75 0 0 0-.75.75v11.25c0 .087.015.17.042.248a3 3 0 0 1 5.958.464c.853-.175 1.522-.935 1.464-1.883a18.659 18.659 0 0 0-3.732-10.104 1.837 1.837 0 0 0-1.47-.725H15.75Z" />
                                    <path d="M19.5 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z" />
                                </svg>
                                <span class="font-medium text-xs leading-4 tracking-tight">Free Shipping</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-[#CAA649]">
                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                </svg>
                                <span class="font-medium text-xs leading-4 tracking-tight">Satisfaction Guaranteed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SECTION 2 -->
        <div class="container max-w-[1200px] mb-20">
            <p class="font-bebas text-[40px] leading-10 tracking-tight uppercase lg:text-7xl mb-10 text-center text-black font-bold">Expect Fast and Dramatic Results</p>
            <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                <picture>
                    <source srcset="/images/sms/order-before.webp" type="image/webp">
                    <img src="/images/sms/order-before.png" alt="">
                </picture>
                <p class="font-bold text-3xl md:text-7xl leading-8 tracking-tight text-center">VS</p>
                <picture>
                    <source srcset="/images/sms/order-after.webp" type="image/webp">
                    <img src="/images/sms/order-after.png" alt="">
                </picture>
            </div>
        </div>
        <!-- SECTION 3 -->
        <div class="container max-w-[1200px] flex flex-col items-center">
            <p class="text-xl md:text-4xl leading-7 tracking-tight font-bold text-center mb-10">87% of Men Will Experience Real, Dramatic and <br class="max-md:hidden"> Noticeable Results in the First 17 Days</p>
            <picture>
                <source media="(min-width: 768px)" srcset="/images/sms/order-drastic-desktop.webp" type="image/webp">
                <img src="/images/sms/order-drastic.png" alt="" class="md:w-full">
            </picture>
        </div>
        <!-- SECTION 4 -->
        <div class="container max-w-[1200px] px-5 py-16">
            <div class="flex flex-col items-center mb-10 mt-5">
                <p class="mb-10 font-bold text-[36px] leading-8 font-bebas tracking-tight  text-center text-black uppercase">Become a Part of the Many Men
                    Who Have Enhanced Their Sex Lives Because of <span class="text-primary-2">Penaril</span></p>
                <p class="font-montserrat font-bold text-xl tracking-tight text-center text-primary-2 mb-5">Real Customers, Real result.</p>
                <p class="font-montserrat font-normal tracking-tight text-center">Hear it straight from men who have experienced mind-blowing results!</p>
            </div>
            <div class="grid xl:grid-cols-2 gap-10">
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony1.png" type="image/png">
                            <img src="/images/sms/testimony1.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size1.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-6 sm:space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">Massive improvement!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I was tired of feeling insecure about my size. After using Penaril for two months, I gained noticeable length and girth, and my confidence shot through the roof. My wife has definitely noticed the difference too!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight">MICHAEL S., 38 Y.O</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">AUSTIN, TX</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony2.png" type="image/png">
                            <img src="/images/sms/testimony2.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size2.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-6 sm:space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">This is a no brainer!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I’ve tried so many products that claim to work, but Penaril is the only one that actually delivered. I’m seeing real gains in both size and stamina. My partner is loving it just as much as I am!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight uppercase">Ryan T., 35 y.o.</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">Chicago, IL</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony3.png" type="image/png">
                            <img src="/images/sms/testimony3.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size3.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">Best decision I ever made!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I’ve always been skeptical about male enhancement supplements, but I took a chance with Penaril. Within a few weeks, I saw a real difference—stronger, harder erections and better stamina. I’ll never stop using this!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight">DAVID L., 40 Y.O.</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">PHOENIX, AZ</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony4.png" type="image/png">
                            <img src="/images/sms/testimony4.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size4.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-6 sm:space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">Unbelievable results!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I’ve spent money on extenders, pumps, and other pills that did nothing. Penaril is the first thing that actually worked! I’ve gained size, my erections are harder than ever, and my confidence is through the roof!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight">CHRIS B., 36 Y.O</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">MIAMI, FL</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony5.png" type="image/png">
                            <img src="/images/sms/testimony5.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size5.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-6 sm:space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">Stronger, longer, better!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I wasn’t just looking for size—I wanted better performance. Penaril delivered both! My erections last longer, I have insane stamina, and yes, I’ve gained noticeable inches. This stuff is the real deal!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight">JOSH M., 42 Y.O</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">DENVER, CO</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row">
                    <div class="md:basis-56 md:h-full relative shrink-0">
                        <picture class="shrink-0 md:h-full">
                            <source media="(min-width: 320px)" srcset="/images/sms/testimony6.png" type="image/png">
                            <img src="/images/sms/testimony6.png" alt="" class="h-full object-cover">
                        </picture>
                        <img src="/images/sms/size6.png" alt="" class="absolute bottom-4 right-4">
                    </div>
                    <div class="bg-black space-y-6 sm:space-y-10 p-5">
                        <div class="flex flex-col space-y-2">
                            <p class="text-white font-medium text-3xl leading-8 tracking-tight font-bebas">Game changer!</p>
                            <div class="flex space-x-4 items-center">
                                <img src="/images/sms/5stars.png" alt="" class="h-4 sm:h-5 lg:h-3">
                                <span class="font-bebas text-normal sm:text-xl text-white">VERIFIED CUSTOMER</span>
                                <img src="/images/sms/verified.png" alt="" class="h-5">
                            </div>
                        </div>
                        <div>
                            <p class="font-montserrat text-white text-base font-normal leading-6 tracking-tight">
                                I’ve never felt this confident before. My girlfriend noticed the changes before I did! Bigger, harder, and lasting way longer—Penaril is hands down the best thing I’ve ever used!
                            </p>
                        </div>
                        <div>
                            <p class="font-bold text-[#CAA649] text-base leading-6 tracking-tight">KEVIN R., 33 Y.O</p>
                            <p class="font-light text-white text-base leading-6 tracking-tight">LOS ANGELES, CA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SECTION 5 -->
        <div class="container max-w-[1200px] py-10">

            <div class="flex flex-col space-y-5">
                <p class="mb-5 font-bold uppercase text-[40px] leading-10 font-bebas tracking-tight  text-center text-black">Penaril is the Pinnacle of Penis Enlargement Supplements</p>
                <div class="flex justify-center mb-10">
                    <div class="grid place-content-center gap-5">
                        <div class="flex  space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-[#E4BB5B] shrink-0">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                            </svg>
                            <p  class="font-semibold text-base leading-6 tracking-tight">Formulated with scientifically validated penis enlargement ingredients.</p>
                        </div>
                        <div class="flex space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-[#E4BB5B] shrink-0 ">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                            </svg>
                            <p  class="font-semibold text-base leading-6 tracking-tight">The Only supplement developed with Test Complex and PRO Blend Formulations.</p>
                        </div>
                        <div class="flex space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-[#E4BB5B] shrink-0 ">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                            </svg>
                            <p  class="font-semibold text-base leading-6 tracking-tight">Only Produced in Limited Quantities With Fresh and Potent Ingredients.</p>
                        </div>
                        <div class="flex space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-[#E4BB5B] shrink-0 ">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                            </svg>
                            <p  class="font-semibold text-base leading-6 tracking-tight">Delivered Directly From the Lab to Your Doorstep with 2 Day Express Shipping.</p>
                        </div>
                        <div class="flex space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-[#E4BB5B] shrink-0 ">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                            </svg>
                            <p  class="font-semibold text-base leading-6 tracking-tight">Ranked #1 Penis Enlargement By 15+ Supplement Critics.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SECTION 6 -->
        <div class="bg-black py-20">
            <div class="container max-w-[1200px]">
                <p class="mb-10 text-white text-[40px] md:text-5xl leading-10 tracking-tight font-bold font-bebas text-center">A PROVEN PENIS <br class="md:hidden">ENLARGEMENT FORMULA</p>
                <div class="flex items-center justify-center">
                    <picture>
                        <source media="(min-width: 768px)" srcset="/images/sms/order-cpd-desktop.webp" type="image/webp">
                        <img src="/images/sms/order-cpd.png" alt="" class="w-full">
                    </picture>
                </div>
            </div>
        </div>
        <!-- SECTION 7 -->
        <div class="container max-w-[1200px] py-20">
            <div class="flex flex-col items-center mb-10">
                <picture class="shrink-0 mb-5">
                    <source media="(min-width: 768px)" srcset="/images/sms/money-back-seal.webp" type="image/webp">
                    <img src="/images/sms/money-back-seal.png" alt="" class="w-full">
                </picture>
                <p class="mb-5 text-[40px] leading-10 text-black font-bold tracking-tight text-center font-bebas uppercase">Penaril Care’s About <br class="md:hidden">Your Results</p>
                <p class="text-center leading-6 tracking-tight text-base md:text-lg font-normal">The majority of supplement companies like to talk a big game, but when it comes to results, <b>they fail to stand behind their products.</b></p>
            </div>
            <div class="">
                <p class="text-center text-primary-2 text-3xl font-bold tracking-tight leading-8 mb-5">Instead, with Penaril, You <br class="md:hidden">Will Receive:</p>
                <div class="flex justify-center">
                    <div class="flex flex-col justify-center space-y-4">
                        <div class="flex space-x-3 items-center">
                            <picture class="shrink-0">
                                <source media="(min-width: 768px)" srcset="/images/sms/checkbox-desktop.webp" type="image/webp">
                                <img src="/images/sms/checkbox.png" alt="" class="h-5 md:h-8">
                            </picture>
                            <p class="font-semibold text-base md:text-lg leading-8 tracking-tight">Guaranteed & Proven Results</p>
                        </div>
                        <div class="flex space-x-3 items-center">
                            <picture class="shrink-0">
                                <source media="(min-width: 768px)" srcset="/images/sms/checkbox-desktop.webp" type="image/webp">
                                <img src="/images/sms/checkbox.png" alt="" class="h-5 md:h-8">
                            </picture>
                            <p class="font-semibold text-base md:text-lg leading-8 tracking-tight">100% Money Back Promise</p>
                        </div>
                        <div class="flex space-x-3 items-center">
                            <picture class="shrink-0">
                                <source media="(min-width: 768px)" srcset="/images/sms/checkbox-desktop.webp" type="image/webp">
                                <img src="/images/sms/checkbox.png" alt="" class="h-5 md:h-8">
                            </picture>
                            <p class="font-semibold text-base md:text-lg leading-8 tracking-tight">90 Day Risk Free Guarantee</p>
                        </div>
                        <div class="flex space-x-3 items-center">
                            <picture class="shrink-0">
                                <source media="(min-width: 768px)" srcset="/images/sms/checkbox-desktop.webp" type="image/webp">
                                <img src="/images/sms/checkbox.png" alt="" class="h-5 md:h-8">
                            </picture>
                            <p class="font-semibold text-base md:text-lg leading-8 tracking-tight">Gold Seal Quality Approval</p>
                        </div>
                        <div class="flex space-x-3 items-center">
                            <picture class="shrink-0">
                                <source media="(min-width: 768px)" srcset="/images/sms/checkbox-desktop.webp" type="image/webp">
                                <img src="/images/sms/checkbox.png" alt="" class="h-5 md:h-8">
                            </picture>
                            <p class="font-semibold text-base md:text-lg leading-8 tracking-tight">Hassle Free Customer Service - 7 Days a Week</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SECTION 8 -->
        <div class="container max-w-[1200px] py-10">
            <p class="mb-10 text-[40px] leading-10 text-black font-bold tracking-tight text-center font-bebas uppercase">The Expectations of penaril</p>
            <div class="grid md:grid-cols-2 gap-4">
                <picture class="shrink-0 mb-5">
                    <source media="(min-width: 768px)" srcset="/images/sms/s3-chart-dk.png" type="image/png">
                    <img src="/images/sms/s3-chart-mb.png" alt="" class="w-full">
                </picture>
                <picture class="shrink-0 mb-5">
                    <source media="(min-width: 768px)" srcset="/images/sms/s3-chart2-dk.png" type="image/png">
                    <img src="/images/sms/s3-chart2-mb.png" alt="" class="w-full">
                </picture>
            </div>
        </div>
        <!-- SECTION 9 -->
        <div class="container max-w-[1200px] py-10">
            <p class="mb-10 text-[40px] leading-10 text-black font-bold tracking-tight text-center font-bebas uppercase">Your Satisfaction is all that matters</p>
            <p class="mb-10">
                Penaril is the culmination of a decades-long search for the ultimate penis enlargement formula. We helped thousands of men gain the hardness, size and confidence that transformed their lives. Penaril became the #1 best-selling penis enlargement pill for three consecutive years, and it is widely-regarded as the best penis enlargement supplement of our time.
            </p>
            <p class="mb-10">
                Our passion to create the perfect penis enlargement formula has led to the development of two new, highly-specialized penis enhancing supplements, <b>Penaril Ultra</b>and <b>Penaril Prime</b>. With Penaril Ultra and Penaril Prime, your results with Penaril will reach maximum potential, allowing you to gain the ultimate size, sex drive, and stamina, faster than ever before.
            </p>
            <div class="container px-5 mb-16">
                <div class="border-l-8 border-blue-400 pl-4 mb-10">
                    <b>Penaril Ultra</b> is a powerful, customized formula with handpicked erection boosting ingredients to increase the effects of Penaril. Men that stack Penaril Ultra with Penaril dramatically improve nutrient absorption and bioavailability by as much as 200% for faster and more noticeable results.
                </div>
                <div class="border-l-8 border-green-400 pl-4">
                    <b>Penaril Prime</b> is an exclusive, highly specialized erectogenic booster, designed specifically to enhance the effects of Penaril and Penaril Ultra by maximizing erection response, hardness, and duration, allowing you to gain the ultimate sexual performance boost when it matters most.
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-5 place-content-evenly"  x-data="{modalIsOpen: false, product: null, image: null}">
                <div class="container flex flex-col mb-16">
                    <p class="mb-10 text-[40px] leading-10 text-[#079EDD] font-bold tracking-tight text-center font-bebas uppercase">Penaril Ultra</p>
                    <div class="flex flex-col items-center">
                        <picture class="shrink-0 mb-5 w-full md:w-72">
                            <source media="(min-width: 768px)" srcset="/images/sms/b_ultra_vigor_desktop.webp" type="image/webp">
                            <img src="/images/sms/b_ultra_vigor.png" alt="" class="object-cover">
                        </picture>
                    </div>
                    <div class="flex flex-col items-center">
                        <picture class="mb-5">
                            <source media="(min-width: 768px)" srcset="/images/sms/normally.webp" type="image/webp">
                            <img src="/images/sms/normally.png" alt="" class="w-full">
                        </picture>
                        <button  @click="modalIsOpen = true; product = 'Penaril Ultra'; image = 'ultra'" class="underline leading-4 text-red-600 text-base font-medium cursor-pointer tracking-tight">View Label</button>
                    </div>
                </div>
                <div class="container flex flex-col">
                    <p class="mb-10 text-4xl leading-10 text-green-500 font-medium tracking-tight text-center font-bebas">Penaril Prime</p>
                    <div class="flex flex-col items-center">
                        <picture class="shrink-0 mb-5 w-full md:w-72">
                            <source media="(min-width: 768px)" srcset="/images/sms/c_ultra_enhance_desktop.webp" type="image/webp">
                            <img src="/images/sms/c_ultra_enhance.png" alt="" class="w-full">
                        </picture>
                    </div>
                    <div class="flex flex-col items-center">
                        <picture class="mb-5">
                            <source media="(min-width: 768px)" srcset="/images/sms/normally.webp" type="image/webp">
                            <img src="/images/sms/normally.png" alt="" class="w-full">
                        </picture>
                        <button @click="modalIsOpen = true; product = 'Penaril Prime'; image = 'prime'" class="underline leading-4 text-red-600 text-base font-medium cursor-pointer tracking-tight">View Label</button>
                    </div>
                </div>
                <div x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen" @keydown.esc.window="modalIsOpen = false" @click.self="modalIsOpen = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 pb-8 backdrop-blur-md lg:p-8" role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
                    <div>
                        <div x-show="modalIsOpen" x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100" class="flex flex-col h-full w-full max-w-screen-lg flex-col rounded-2xl border border-neutral-300 bg-white">
                            <div class="flex items-center justify-between px-6 py-8">
                                <h3 id="defaultModalTitle" class="text-xl max-md:whitespace-pre-wrap lg:text-2xl" x-text="product"></h3>
                                <button @click="modalIsOpen = false" aria-label="close modal" class="font-bold cursor-pointer">
                                    X
                                </button>
                            </div>
                            <div  class="relative flex items-center justify-center">
                                <template x-if="image === 'ultra'">
                                    <picture class="grow-0 h-full">
                                        <source srcset="/images/sms/penaril_ultra_sf.webp" type="image/webp">
                                        <img src="/images/sms/penaril_ultra_sf.png" alt="" class="object-fit h-96">
                                    </picture>
                                </template>
                                <template x-if="image === 'prime'">
                                    <picture class="grow-0 h-full">
                                        <source srcset="/images/sms/penaril_prime_sf.webp" type="image/webp">
                                        <img src="/images/sms/penaril_prime_sf.png" alt="" class="object-fit h-96">
                                    </picture>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- SECTION 10 -->
        <div class="bg-black py-16">
            <div class=" container max-w-[1200px] text-center text-white ">
                <p class="tracking-tight leading-8 font-bold text-xl md:text-4xl">How to Get Extreme Results with</p>
                <p class="text-primary-2 tracking-tight leading-9 font-bold text-3xl">Penaril</p>
                <div class="flex justify-center items-center">
                    <picture class="shrink-0 w-full md:w-[60%]">
                        <source media="(min-width: 768px)" srcset="/images/sms/penaril_stack.webp" type="image/webp">
                        <img src="/images/sms/penaril_stack.png" loading="lazy" alt="" class="">
                    </picture>
                </div>
                <p class="text-start font-semibold leading-6 tracking-tight text-base mb-10">Taking Penaril with Penaril Ultra and Penaril Prime will deliver the maximum levels of testosterone enhancement, blood-flow boosting and penis enlargement nutrients that the body can handle, and it should only be reserved for serious men who only want the best and most powerful results possible.</p>
                <p class="text-start font-semibold leading-6 tracking-tight text-base">With Penaril Ultra and Penaril Prime, you now have everything you need to take your Penaril results to the highest levels. Add length and girth to your erections, maximize erection hardness and duration, and best of all – you get to experience the best sex of your life with every chance you get.</p>
            </div>
        </div>
        <!-- SECTION 11 -->
        <div class="container max-w-[1200px] md:p-10 mb-20">
            <div class="flex flex-col md:flex-row">
                <picture class="shrink-0 md:w-1/2">
                    <source media="(min-width: 768px)" srcset="/images/sms/order_s11.webp" type="image/webp">
                    <img src="/images/sms/order_s11.png" loading="lazy" alt="" class="h-full">
                </picture>
                <div class="bg-[#EEEEEE] px-5 py-10 md:order-first">
                    <p class="leading-7 text-lg tracking-tight font-normal">The combined power of all three stacking supplements will give you revolutionary male enhancement, penis enlargement and performance boosting results. No other supplement stack in the industry can compare to the level of complexity, quality, and performance, delivered by Penaril with Penaril Ultra and Penaril Prime.</p>
                </div>
            </div>
        </div>
        <!-- SECTION 12 -->
        <div class="container max-w-[1200px] flex justify-center mb-20">
            <div class="md:w-[60%]">
                <p class="text-base font-normal leading-6 tracking-tight mb-14">
                    <b>Penaril Ultra</b> and <b>Penaril Prime</b> normally retail for $89.95 each, but when you get both supplements with <b>Penaril</b>, you pay just $30 for each additional supplement, for a whopping savings of up to $190 every month!
                </p>
                <div class="flex flex-col items-center">
                    <picture class="shrink-0 mb-5">
                        <source media="(min-width: 768px)" srcset="/images/sms/usa_made_seal.webp" type="image/webp">
                        <img src="/images/sms/usa_made_seal.png" loading="lazy" alt="" class="w-full md:w-72">
                    </picture>
                    <div class="grid grid-cols-2 gap-5">
                        <picture class="shrink-0">
                            <source media="(min-width: 768px)" srcset="/images/sms/guaranteed.webp" type="image/webp">
                            <img src="/images/sms/guaranteed.png" loading="lazy" alt="" class="w-full  md:w-56">
                        </picture>
                        <picture class="shrink-0">
                            <source media="(min-width: 768px)" srcset="/images/sms/money-back-seal.webp" type="image/webp">
                            <img src="/images/sms/money-back-seal.png" loading="lazy" alt="" class="w-full  md:w-56">
                        </picture>
                    </div>
                </div>
            </div>
        </div>
        <div>

            <?php $form = ActiveForm::begin([

                'id'                   => 'make-order',
                'enableAjaxValidation' => TRUE,

                'options'     => [// e.g., a Tailwind utility class for spacing or background color
                    'class' => 'space-y-6 '],
                'fieldConfig' => [// controls the default template for each input field
                    'template'     => "{label}\n{input}\n{error}",

                    // label options
                    'labelOptions' => ['class' => 'uppercase font-semibold text-sm',],

                    // input options
                    'inputOptions' => [// for example, a common set of Tailwind classes for inputs
                        'class' => 'block w-full px-3  bg-white py-2 tracking-tight border border-[#ccc]
                             text-base rounded-sm'],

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
                            $product_1 = Yii::$app->params['penaril_elite_1_month'];
                            $product_2 = Yii::$app->params['penaril_superior_1_month'];
                            $product_3 = Yii::$app->params['penaril_maximum_1_months'];
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-form-section pb-10 md:pb-20">
                <div class="container max-w-[1200px] mx-auto">
                    <div class="text-center text-[30px] md:text-[80px] font-oswald font-medium tracking-tight text-black pt-3 pb-14 md:pb-12">
                        Start Your Order Below
                    </div>
                    <div class="flex  items-center bg-gradient-to-b from-[#f9f9f9] to-[#e6e6e6] overflow-hidden rounded-md border border-[#949494]">
                        <div class="py-6 px-4 text-[28px] md:text-[54px] bg-black font-oswald text-white rounded-l-md">Step&nbsp;1</div>
                        <div class="px-5 ">Input Your Shipping Information</div>
                    </div>
                    <div class=" md:px-14 pt-6 pb-12 rounded-b-[10px]">

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="form-input">
                                <?= $form->field($model,
                                    'firstName',
                                    [
                                        'options'      => ['class' => '']]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'lastName',
                                    [
                                        'options'      => ['class' => '']]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'email',
                                    [
                                        'options'      => ['class' => '']])
                                    ->textInput()
                                    ->input('email',
                                        ['maxlength' => TRUE]) ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'phone',
                                    [
                                        'options'      => ['class' => '']])
                                    ->textInput()
                                    ->input('tel',
                                        ['maxlength' => TRUE]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingAddress1',
                                    ['options'      => ['class' => '']]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingCity',
                                    ['options'      => ['class' => '']]); ?>
                            </div>
                            <div class="form-input">
                                <?= $form->field($model,
                                    'shippingZip',
                                    ['options'      => ['class' => '']])
                                    ->input('tel'); ?>
                            </div>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="form-input">
                                    <?= $form->field($model,
                                        'shippingCountry',
                                        ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm border border-[#ccc] tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                            'options'      => ['class' => '']])
                                        ->dropDownList($model->getCountries(),
                                            ['onchange' => 'getState(this.value, "[name=\'OrderForm[shippingState]\']")']); ?>
                                </div>
                                <div class="form-input">
                                    <?= $form->field($model,
                                        'shippingState',
                                        ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm border border-[#ccc] tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                            'options'      => ['class' => '']])
                                        ->dropDownList($model->getStates(),
                                            ['prompt' => 'State']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="bg-gradient-to-b from-[#a7d248] to-[#5aa207] leading-none drop-shadow-[-2px_2px_1px_rgba(0,0,0,0.3)] rounded-full text-2xl md:text-[40px] py-2.5 text-white font-semibold cursor-pointer max-w-[220px] md:max-w-[390px] font-oswald w-full block mx-auto  uppercase "
                            type="button"
                            id="button_order_step_one">CONTINUE TO STEP 2
                    </button>
                    <br><br>
                    <div>
                        <img src="/images/secure-logos2.png" class="mx-auto grayscale" alt="">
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

                    <div class="mt-10 hidden" id="choose_options">
                        <div class="flex  items-center bg-gradient-to-b from-[#f9f9f9] to-[#e6e6e6] overflow-hidden rounded-md border border-[#949494]">
                            <div class="py-6 px-4 text-[28px] md:text-[54px] bg-black font-oswald text-white rounded-l-md">Step&nbsp;2</div>
                            <div class="px-5 ">Select your preferred package below</div>
                        </div>
                        <div class="max-w-[640px] md:mx-auto grid md:px-4 gap-3 items-end mt-10"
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
                                       value="penaril_elite_1_month"
                                       id="product_1">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_1">
                                    <img src="/images/order/penaril/3-19-2025/s3-1.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/3-19-2025/s3-1-selected.png"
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
                                       data-normal_amount="520"
                                       data-save_amount="280"
                                       data-level="Superior Expansion Level"
                                       value="penaril_superior_1_month"
                                       id="product_2">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_2">
                                    <img src="/images/order/penaril/3-19-2025/s3-2.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/3-19-2025/s3-2-selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>
                            </div>

                            <div class="mb-12 md:mb-14 pt-4">
                                <div class="flex items-center justify-center">
                                    <img src="/images/order/star.png" alt="">
                                    <span class="font-semibold text-[#DE0000] text-[25px] md:text-3xl mx-4">SPECIAL OFFER</span>
                                    <img src="/images/order/star.png" alt="">
                                </div>
                                <div class="text-center font-semibold text-[18px] md:text-3xl pt-px">
                                    Save HUGE and get the BEST results
                                </div>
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
                                       data-normal_amount="640"
                                       data-save_amount="370"
                                       data-level="Maximum Expansion Level"
                                       value="penaril_maximum_1_months"
                                       id="product_3">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_3">
                                    <img src="/images/order/penaril/3-19-2025/s3-3.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/3-19-2025/s3-3-selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>
                            </div>


                        </div>
                    </div>

                    <div class="order-form-box mt-10"
                         id="order_step_three"
                         style="display: none;">
                        <div class="flex  items-center bg-gradient-to-b from-[#f9f9f9] to-[#e6e6e6] overflow-hidden rounded-md border border-[#949494]">
                            <div class="py-6 px-4 text-[28px] md:text-[54px] bg-black font-oswald text-white rounded-l-md">Step&nbsp;3</div>
                            <div class="px-5 ">Enter Credit Card Information</div>
                        </div>
                        <div class="md:px-14 pb-10 mt-6">

                            <div class="order-form-data">
                                <input type="hidden"
                                       name="OrderForm[creditCardType]"
                                       id="cc_type">
                                <div class="grid gap-4 grid-cols-12">
                                    <div class="col-span-12 md:col-span-6" id="cc_container">
                                        <?= $form->field($model,
                                            'cardNumber',
                                            ['inputOptions' => ['placeholder' => 'Card Number'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->input('tel',
                                                ['maxlength' => TRUE]); ?>
                                    </div>
                                    <div class="col-span-12 md:col-span-3">
                                        <?= $form->field($model,
                                            'fields_expmonth',
                                            ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm border border-[#ccc] tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->dropDownList($model->getMonths(),
                                                ['prompt'   => ['text'    => 'Month',
                                                    'options' => ['disabled' => TRUE,
                                                        'selected' => TRUE]],
                                                    'onchange' => '$("[name=\'OrderForm[fields_expyear]\']").blur();']); ?>
                                    </div>
                                    <div class="col-span-12 md:col-span-3">
                                        <?= $form->field($model,
                                            'fields_expyear',
                                            ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 rounded-sm border border-[#ccc] tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                                                'options'      => ['class' => ' cc_field']])
                                            ->dropDownList($model->getYears(),
                                                ['prompt'   => ['text'    => 'Year',
                                                    'options' => ['disabled' => TRUE,
                                                        'selected' => TRUE]],
                                                    'onchange' => '$("[name=\'OrderForm[fields_expmonth]\']").blur();']); ?>
                                    </div>
                                    <div class="col-span-12 md:col-span-6">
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
                                    <div>
                                        <div class="font-semibold text-[11px] md:text-lg"  id="prod_level"></div>
                                        <div class="font-semibold text-[11px] md:text-base" id="product_list">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] md:text-lg" >$<span id="total"></span></div>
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
                                    <div class="text-[11px] md:text-lg" >FREE</div>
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
                        <div class="mt-8">
                            <?= \yii\helpers\Html::submitButton('<span>Complete My Order!</span>',
                                ['class' => 'cc_field bg-gradient-to-b from-[#a7d248] to-[#5aa207] font-oswald leading-none drop-shadow-[-2px_2px_1px_rgba(0,0,0,0.3)] rounded-full text-2xl md:text-[40px] py-2.5 text-white font-semibold  w-full block mx-auto uppercase mt-16',
                                    'id'    => 'button_complete_order']) ?>
                            <div id="paypal_button_container"
                                 class="pp_field"
                                 style="display: none;"></div>
                        </div>
                        <div class="mt-14 bg-[#ebfbff] border border-[#d1d4d5]">
                            <?= $form->field($model,
                                'terms',
                                ['options' => ['id'    => 'terms_check']])
                                ->checkbox(['checked' => TRUE,
                                    'class' => 'transform scale-150',
                                    'labelOptions'=>['class'=>'flex items-center py-2.5 ps-2.5'],
                                    'label' => '<span class="ms-4">Click the checkbox to agree to the <a class="font-semibold text-[#337ab7]" href="' . Url::to(['/terms']) . '">Subscription Terms and Conditions.</a></span>'
                                ]) ?>
                        </div>



                        <div class="mx-auto text-black mt-5 leading-6 text-[12px] md:text-base"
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
    </div>




<?php

echo Yii::$app->view->renderFile('@app/views/components/orderModal.php');

$this->registerJsFile(Url::to(['/js/cleave.js']),
    ['depends' => 'yii\web\JqueryAsset']);
$this->registerJsFile(Url::to(['/js/order.js?v=1.01']),
    ['depends' => 'yii\web\JqueryAsset']);
$this->registerJs(<<<JS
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
        $('#order_summary, #order_step_three, #order_footer, #choose_options, #order_step_two_b').show();
        $('html, body').animate({ scrollTop: $('#order_step_two_b').offset().top - 50 }, 200);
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