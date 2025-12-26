<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Order | Penaril';

$next_page = '/penaril/upsell'

?>

    <script src="
https://cdn.jsdelivr.net/npm/wowjs@1.1.3/dist/wow.min.js
"></script>
    <link href="
https://cdn.jsdelivr.net/npm/wowjs@1.1.3/css/libs/animate.min.css
" rel="stylesheet">
    <script>
        new WOW().init();
        document.addEventListener('alpine:init', () => {
            Alpine.data('countUp', () => ({
                value: 0,
                endValue: 0,
                isVisible: false,
                init() {
                    this.endValue = parseInt(this.$el.dataset.count);  // Get the final count value
                    this.observe();  // Start observing when the element enters the viewport
                },
                observe() {
                    let observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && !this.isVisible) {
                                this.animateCountUp();  // Trigger the count-up animation
                                this.isVisible = true;  // Mark as counted to avoid repeated animation
                            }
                        });
                    });
                    observer.observe(this.$el);  // Observe the current element
                },
                animateCountUp() {
                    let start = 0;
                    let duration = 2000;  // Animation duration (ms)
                    let startTime = null;

                    const step = (timestamp) => {
                        if (!startTime) startTime = timestamp;
                        let progress = timestamp - startTime;
                        let current = Math.min(progress / duration, 1);
                        this.value = Math.floor(current * this.endValue);  // Update the value

                        if (progress < duration) {
                            window.requestAnimationFrame(step);  // Continue the animation
                        } else {
                            this.value = this.endValue;  // Ensure the final value is set
                        }
                    };

                    window.requestAnimationFrame(step);  // Start the animation
                }
            }));
        });
    </script>
<div  x-data="{
            visible: false,

              checkIfInView() {
                const image = this.$refs.image;
                const rect = image.getBoundingClientRect();
                if (rect.top >= 0 && rect.bottom <= window.innerHeight) {
                    this.visible = true;
                }

              },
              scrollToSection(sectionId) {
                  const element = document.getElementById(sectionId);
                  element.classList.remove('hidden');

                   const elementPosition = element.getBoundingClientRect().top + window.pageYOffset - 50;
                      window.scrollTo({
        top: elementPosition,
        behavior: 'smooth'
    });
              }
    }" @scroll.window="checkIfInView()" class="pb-20 font-poppins">
    <div
            class="text-center  text-[20px] md:text-[30px] font-bold text-white bg-gradient-to-b from-[#444444] to-[#141414] py-4 md:py-8">
        The Most Superior Penis Enlargement Pill of 2025
    </div>
    <div class="container">
        <div class="grid items-center pt-5 md:grid-cols-2 md:pt-10">
            <div class="flex items-center justify-center order-1 col-span-1 mb-4 md:order-2 md:justify-start">
                <div class="pr-[10px] md:pr-[20px] mr-[10px] md:mr-[27px] border-r-[2px] border-gray-200">
                    <img src="/images/s2/penaril/as-low-desktop.png" alt="" class="w-[80px] mb-[4px] hidden md:block">
                    <img src="/images/s2/penaril/as-low-mobile.png" alt=""
                             class="w-[80px] mb-[4px] md:hidden ml-[-1rem]">
                    <div class="text-[32px] md:text-[42px] font-bold text-red-700 leading-none tracking-[-0.9px]">$31.00
                    </div>
                    <div class="text-[12px] md:text-[14px] font-bold italic text-right">per bottle</div>
                </div>
                <div class="mr-[-1rem]">
                    <div class="text-[12px]">Average rating</div>
                    <div class="text-[25px] md:text-[30px] flex items-center leading-[1.3]"><span>4.9</span>
                        <span class="inline-flex"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="26"
                                                       viewBox="0 0 25 26" fill="none">
                                <path
                                        d="M10.9273 4.45908C11.2896 3.34697 12.8629 3.34697 13.224 4.45908L14.516 8.43417C14.5949 8.67626 14.7484 8.8872 14.9544 9.03684C15.1604 9.18648 15.4085 9.26716 15.6631 9.26735H19.8435C21.0136 9.26735 21.499 10.7646 20.5535 11.4529L17.1725 13.909C16.9661 14.0587 16.8123 14.27 16.7334 14.5125C16.6544 14.7551 16.6543 15.0164 16.733 15.259L18.025 19.2341C18.3872 20.3462 17.1133 21.2723 16.1654 20.584L12.7844 18.128C12.5782 17.9783 12.3299 17.8976 12.075 17.8976C11.8202 17.8976 11.5719 17.9783 11.3656 18.128L7.98463 20.584C7.03795 21.2723 5.76525 20.3462 6.12629 19.2341L7.41831 15.259C7.49701 15.0164 7.49687 14.7551 7.41791 14.5125C7.33895 14.27 7.18523 14.0587 6.97878 13.909L3.59899 11.4541C2.65352 10.7659 3.14014 9.26855 4.309 9.26855H8.48816C8.743 9.26862 8.99133 9.18806 9.1976 9.0384C9.40386 8.88874 9.55749 8.67766 9.63649 8.43538L10.9285 4.46029L10.9273 4.45908Z"
                                        fill="#FF7A00" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="26" viewBox="0 0 25 26"
                                 fill="none">
                                <path
                                        d="M10.9273 4.45908C11.2896 3.34697 12.8629 3.34697 13.224 4.45908L14.516 8.43417C14.5949 8.67626 14.7484 8.8872 14.9544 9.03684C15.1604 9.18648 15.4085 9.26716 15.6631 9.26735H19.8435C21.0136 9.26735 21.499 10.7646 20.5535 11.4529L17.1725 13.909C16.9661 14.0587 16.8123 14.27 16.7334 14.5125C16.6544 14.7551 16.6543 15.0164 16.733 15.259L18.025 19.2341C18.3872 20.3462 17.1133 21.2723 16.1654 20.584L12.7844 18.128C12.5782 17.9783 12.3299 17.8976 12.075 17.8976C11.8202 17.8976 11.5719 17.9783 11.3656 18.128L7.98463 20.584C7.03795 21.2723 5.76525 20.3462 6.12629 19.2341L7.41831 15.259C7.49701 15.0164 7.49687 14.7551 7.41791 14.5125C7.33895 14.27 7.18523 14.0587 6.97878 13.909L3.59899 11.4541C2.65352 10.7659 3.14014 9.26855 4.309 9.26855H8.48816C8.743 9.26862 8.99133 9.18806 9.1976 9.0384C9.40386 8.88874 9.55749 8.67766 9.63649 8.43538L10.9285 4.46029L10.9273 4.45908Z"
                                        fill="#FF7A00" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="26" viewBox="0 0 25 26"
                                 fill="none">
                                <path
                                        d="M10.9273 4.45908C11.2896 3.34697 12.8629 3.34697 13.224 4.45908L14.516 8.43417C14.5949 8.67626 14.7484 8.8872 14.9544 9.03684C15.1604 9.18648 15.4085 9.26716 15.6631 9.26735H19.8435C21.0136 9.26735 21.499 10.7646 20.5535 11.4529L17.1725 13.909C16.9661 14.0587 16.8123 14.27 16.7334 14.5125C16.6544 14.7551 16.6543 15.0164 16.733 15.259L18.025 19.2341C18.3872 20.3462 17.1133 21.2723 16.1654 20.584L12.7844 18.128C12.5782 17.9783 12.3299 17.8976 12.075 17.8976C11.8202 17.8976 11.5719 17.9783 11.3656 18.128L7.98463 20.584C7.03795 21.2723 5.76525 20.3462 6.12629 19.2341L7.41831 15.259C7.49701 15.0164 7.49687 14.7551 7.41791 14.5125C7.33895 14.27 7.18523 14.0587 6.97878 13.909L3.59899 11.4541C2.65352 10.7659 3.14014 9.26855 4.309 9.26855H8.48816C8.743 9.26862 8.99133 9.18806 9.1976 9.0384C9.40386 8.88874 9.55749 8.67766 9.63649 8.43538L10.9285 4.46029L10.9273 4.45908Z"
                                        fill="#FF7A00" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="26" viewBox="0 0 25 26"
                                 fill="none">
                                <path
                                        d="M10.9273 4.45908C11.2896 3.34697 12.8629 3.34697 13.224 4.45908L14.516 8.43417C14.5949 8.67626 14.7484 8.8872 14.9544 9.03684C15.1604 9.18648 15.4085 9.26716 15.6631 9.26735H19.8435C21.0136 9.26735 21.499 10.7646 20.5535 11.4529L17.1725 13.909C16.9661 14.0587 16.8123 14.27 16.7334 14.5125C16.6544 14.7551 16.6543 15.0164 16.733 15.259L18.025 19.2341C18.3872 20.3462 17.1133 21.2723 16.1654 20.584L12.7844 18.128C12.5782 17.9783 12.3299 17.8976 12.075 17.8976C11.8202 17.8976 11.5719 17.9783 11.3656 18.128L7.98463 20.584C7.03795 21.2723 5.76525 20.3462 6.12629 19.2341L7.41831 15.259C7.49701 15.0164 7.49687 14.7551 7.41791 14.5125C7.33895 14.27 7.18523 14.0587 6.97878 13.909L3.59899 11.4541C2.65352 10.7659 3.14014 9.26855 4.309 9.26855H8.48816C8.743 9.26862 8.99133 9.18806 9.1976 9.0384C9.40386 8.88874 9.55749 8.67766 9.63649 8.43538L10.9285 4.46029L10.9273 4.45908Z"
                                        fill="#FF7A00" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="26" viewBox="0 0 25 26"
                                 fill="none">
                                <path
                                        d="M10.9273 4.45908C11.2896 3.34697 12.8629 3.34697 13.224 4.45908L14.516 8.43417C14.5949 8.67626 14.7484 8.8872 14.9544 9.03684C15.1604 9.18648 15.4085 9.26716 15.6631 9.26735H19.8435C21.0136 9.26735 21.499 10.7646 20.5535 11.4529L17.1725 13.909C16.9661 14.0587 16.8123 14.27 16.7334 14.5125C16.6544 14.7551 16.6543 15.0164 16.733 15.259L18.025 19.2341C18.3872 20.3462 17.1133 21.2723 16.1654 20.584L12.7844 18.128C12.5782 17.9783 12.3299 17.8976 12.075 17.8976C11.8202 17.8976 11.5719 17.9783 11.3656 18.128L7.98463 20.584C7.03795 21.2723 5.76525 20.3462 6.12629 19.2341L7.41831 15.259C7.49701 15.0164 7.49687 14.7551 7.41791 14.5125C7.33895 14.27 7.18523 14.0587 6.97878 13.909L3.59899 11.4541C2.65352 10.7659 3.14014 9.26855 4.309 9.26855H8.48816C8.743 9.26862 8.99133 9.18806 9.1976 9.0384C9.40386 8.88874 9.55749 8.67766 9.63649 8.43538L10.9285 4.46029L10.9273 4.45908Z"
                                        fill="#FF7A00" />
                            </svg></span>
                    </div>
                    <div class="text-[#9F9F9F] text-[10px] md:text-[12px] tracking-[-0.3px]">more than 20,000+
                        Fullfilled customers</div>
                </div>
            </div>
            <div class="order-2 col-span-1 row-span-2 md:order-1 ">
                <img src="/images/penaril/PRODUCT1.png" class="" alt="">
            </div>
            <div class="order-3 col-span-1">

                <h1 class="py-6 text-sm font-bold text-center md:text-left md:text-xl md:py-0">
                    Scientifically Validated Ingredients for Noticeable Transformation</h1>

                <div class="relative bg-[#F2F2F2] md:bg-transparent -mx-[1rem] md:mx-0 pt-8 md:py-0 px-2">
                    <div class="hidden md:block absolute h-[120%] w-[200%] top-[-10%] left-[-100%] z-[-1] bg-[#F2F2F2]">
                    </div>
                    <ul
                            class="list-none text-black font-normal md:mt-10 text-[16px] md:text-[20px] pl-5 md:pl-0  leading-[1.5] tracking-[-0.3px]">
                        <li class="flex items-start gap-2 pb-6 pr-5 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png" alt=""><span>Exclusive PEN-EX Technology</span>
                        </li>
                        <li class="flex items-start gap-2 pb-6 pr-5 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png" alt=""><span>Featuring N.O.V.A. Blood Flow
                                Technology</span>
                        </li>
                        </li>
                        <li class="flex items-start gap-2 pb-6 pr-5 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png" alt=""><span>28 ultra powerful ingredients for a
                                noticeable transformation</span>
                        </li>
                    </ul>
                    <br>
                    <div class="w-full mb-[-40px] md:mb-0 px-[62.44px] py-[18.92px] bg-gradient-to-r from-[#2bab24] via-[#3ad625]   to-[#1de942] rounded-[10px] shadow-[4.459787368774414px_5.946383476257324px_23.785533905029297px_0px_rgba(21,200,157,0.49)] justify-center items-center gap-[14.87px] inline-flex cursor-pointer"
                         @click="scrollToSection('order-section');">
                        <div class="text-center text-white text-lg leading-[22.89px]">ORDER NOW</div>
                    </div>
                </div>


            </div>
        </div>
    </div>
    <div class="container max-w-[1040px] mx-auto">
        <div class="py-2.5 px-5 border border-[#a4a4a4] text-[#a4a4a4] tracking-tight text-[12px] mt-10">
            † Disclaimer: These statements have not been evaluated by the Food and Drug Administration.
            These products are not intended to diagnose, treat, cure or prevent any disease. Product results may vary from person to person
        </div>
    </div>
    <div class="container" id="order-section">
        <div class="flex items-center justify-center my-20">
            <img src="/images/penaril/usa_icon_check.png" alt="" class="max-w-[51px] md:max-w-fit mr-5">
            <div class="text-sm font-bold text-red-700 md:text-2xl">Manufactured in an FDA-approved facility
            </div>
        </div>
    </div>
    <div class="text-center">
        <div class="inline-block w-32 border-2 border-gray-300"></div>
    </div>

    <div class="text-center font-bold text-[16px] md:text-[30px] mt-16 md:mt-32  mb-16">
        Penaril is not your “everyday” men’s performance supplement.
    </div>
    <div class="container max-w-[880px]  md:pt-20 text-[16px] md:text-[20px] " id="target-q1">
        <div class="wow fadeInUp " data-wow-duration="2s">

            <p class="mb-16">With <span class="font-bold text-red-700">revolutionary ingredients </span>
                formulated for <span class="font-bold text-red-700">dramatic transformation.</span>
            </p>
            <p class="mb-16 font-bold">Learn the 7 Reasons that Separate
                Penaril<br>
                From every other enhancement pill on the market
                today</p>

        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q2">

            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    1
                </div>
            </div>

            <p class="mb-16">
                With <span class="font-bold text-red-700">25 super-ingredients</span>
                and multiple expansion technologies and a completed trio
                of enhancing supplements</p>


        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q3">

            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    2
                </div>
            </div>
            <p class="mb-16">As of <b class="font-bold text-red-700">2025</b>, Penaril is available to the population!
                You’re getting the original
                Penaril formula that was originally intended for the upper-class and elites and now its available to the
                masses.</p>



        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q4">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    3
                </div>
            </div>
            <p class="mb-5">The breakthrough formulation that was discovered
                in 2024 led
                to the final phase development of <b class="font-bold text-red-700">Penaril</b>, which led
                to the
                <b class="font-bold text-red-700">breakthrough penis-enhancing effects</b> of Penaril’s
                scientific
                formulation.
            </p>


        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q5">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    4
                </div>
            </div>
            <p class="mb-5">Due to the exclusivity of Penaril’s extra-rare
                ingredients,
                it is <span class="font-bold text-red-700">NOT SOLD ON AMAZON.</span>
            </p>
            <p class="mb-5">Penaril is ONLY formulated in
                <b class="font-bold text-red-700">FDA-approved</b> facilities and
                laboratories and shipped directly to you.
            </p>
            <p class="mb-16">The <b class="font-bold text-red-700">extremely rare ingredients</b> are
                harvested only twice per
                year, leading to EXTREMELY low inventory year-round.</p>


        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q6">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    5
                </div>
            </div>
            <p class="mb-5">Penaril is the only supplement to feature the cutting-edge <b class="font-bold text-red-700">PEN-EX
                    Growth Technology</b>
                for next-level male performance.</p>
            <p class="mb-5"><b class="font-bold text-red-700">PEN-EX Growth Technology</b> is designed to <b
                        class="font-bold text-red-700">maximize peak performance and
                    firmness</b>, utilizing a premium blend of advanced nitric oxide enhancers and vasodilation
                compounds.
            </p>
            <p class="mb-16">This powerful reaction significantly enhances blood flow and circulation, resulting in <b
                        class="font-bold text-red-700">a
                    rapid growth and firmness</b> for unparalleled results.
            </p>


        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q7">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    6
                </div>
            </div>
            <p class="mb-5">In addition to <b class="text-red-700">PEN-EX Growth Technology</b>, Penaril also
                incorporates <b class="text-red-700">N.O.V.A
                    (Natural Optimization for Vascular Amplification)</b> to elevate performance even further.</p>

            <p class="mb-5"><b class="text-red-700">N.O.V.A</b> amplifies the effects of <b class="text-red-700">PEN-EX Growth Technology, <span
                            class="text-red-700">driving intense tissue
                        expansion and density</span></b>, leading to noticeable improvements in firmness, endurance, and
                overall
                male vitality.
            </p>

            <p class="mb-16">This powerhouse formula is packed with <b class="font-bold text-red-700">high-grade
                    standardized extracts</b> that
                stimulate multiple pathways to <b class="font-bold text-red-700">elevate free and total T-Levels,
                    unlocking peak male performance</b>.
            </p>

        </div>

        <div class="wow fadeInUp " data-wow-duration="2s" id="target-q8">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div
                        class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px] font-poppins font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    7
                </div>
            </div>
            <p class="mb-5">We spared no expense when creating Penaril.<br>
                <b class="font-bold text-red-700">A $465
                    million investment was made in supplement ingredient
                    research.</b>
            </p>


        </div>
    </div>

    <div id="target-q9" class="wow fadeInUp " data-wow-duration="2s">
        <div class="my-32 text-center">
            <h2 class="font-poppins text-[20px] md:text-2xl font-bold">WHY DID WE CREATE THE ULTIMATE<br>
                MALE ENHANCEMENT SOLUTION? </h2><br>

            <div class="font-poppins text-[20px] md:text-2xl font-bold">
                Because…
            </div>
        </div>


        <div class="container pt-11 pb-20 text-[19px]">
            <div class="grid gap-20 md:grid-cols-12">
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="/images/penaril/p1.png"
                             alt="image" class="w-full mx-auto transition-transform duration-1000">
                    </div>
                    <div class="grid grid-cols-7 gap-2 pr-4 text-white py-11 place-items-center ">
                        <div class="col-span-3 text-center">
                            <div data-count="91" x-data="countUp" x-init="init"
                                 class="text-white text-[100px] font-semibold font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 font-poppins">of women are naturally drawn to men with unmatched
                            confidence and presence.
                        </div>

                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="/images/penaril/p2.png"
                             alt="image" class="w-full mx-auto transition-transform duration-1000">


                    </div>
                    <div class="grid grid-cols-7 gap-2 pr-4 text-white py-11 place-items-center">
                        <div class="col-span-3 text-center">
                            <div data-count="83" x-data="countUp" x-init="init"
                                 class="text-white text-[100px] font-semibold font-steelfish italic">

                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 font-poppins">of women admit that attraction and performance play a major
                            role in their satisfaction.
                        </div>
                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="/images/penaril/p3.png"
                             alt="image" class="w-full mx-auto transition-transform duration-1000">


                    </div>
                    <div class="grid grid-cols-7 gap-3 pr-4 text-white py-11 place-items-center">
                        <div class="col-span-3 text-center">
                            <div data-count="94" x-data="countUp" x-init="init"
                                 class=" text-white text-[100px] font-semibold font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 font-poppins">of women openly discuss their partner’s ability to impress
                            and satisfy.
                        </div>
                    </div>
                </div>
                <div class="md:col-start-3 md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="/images/penaril/p4.png"
                             alt="image" class="w-full mx-auto transition-transform duration-1000">
                    </div>
                    <div class="grid grid-cols-7 gap-2 pr-4 text-white py-11 place-items-center">
                        <div class="col-span-3 text-center">
                            <div data-count="96" x-data="countUp" x-init="init"
                                 class="text-white text-[100px] font-semibold font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 font-poppins">
                            of women admit that size plays a role in satisfaction.
                        </div>
                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)] ">
                    <div class="relative overflow-hidden">
                        <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''" src="/images/penaril/p5.png"
                             alt="image" class="w-full mx-auto transition-transform duration-1000">

                    </div>
                    <div class="grid grid-cols-7 gap-4 pr-2 text-white py-11 place-items-center">
                        <div class="col-span-3 text-center">
                            <div data-count="100" x-data="countUp" x-init="init"
                                 class="text-white text-[100px] font-semibold font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 font-poppins">of women say confidence and performance make all the
                            difference in their experience.
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="container text-[16px] md:text-[20px] max-w-[900px]">
            <div>
                <h2 class="text-center text-[22px] md:text-[26px] my-20 font-bold">
                    Penaril is the Ultimate in Men's Luxury Supplementation
                </h2>

                <p class="mb-8">Penaril is a high-potency formula crafted for the sophisticated man who accepts only the
                    finest in life.</p>


                <p class="mb-8">Engineered to be the most advanced male enhancement solution, Penaril is crafted to
                    amplify <b class="text-red-700">size, stamina, and overall performance </b>like never before.</p>

            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="mx-auto my-20">

            <div class="">
                 <p class="mb-8">Each ingredient in Penaril is sourced from the purest, most elite origins and enhanced for maximum bioavailability, delivering unparalleled benefits at a cellular level.</p>

                <p class="mb-8">Penaril’s proprietary blend works <b class="text-red-700">powerfully to enhance blood flow</b>,
                    naturally supporting <b class="text-red-700">growth and endurance</b> for long-lasting performance and confidence.</p>

            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="mx-auto my-20">
            <div class="">

                <p class="mb-8">The formula’s powerful botanicals and adaptogens are expertly chosen to <b
                            class="text-red-700">enhance drive and boost male vitality</b>, giving you the edge you need.
                </p>

                <p class="mb-8">Additionally, Penaril helps <b class="text-red-700">support balanced T-Levels</b>,
                    leading to <b class="text-red-700">consistent energy, endurance, and peak performance</b>, crafted
                    with precision and backed by advanced research.</p>
            </div>
            <img src="/images/penaril/ICON.svg" alt="" class="mx-auto my-20">
            <div class="">

                <p class="mb-8">
                    Made for men who want the best, <b class="text-red-700">Penaril</b> is more than just a supplement—it
                    <b class="text-red-700">boosts male performance and vitality.</b> Designed with high-quality ingredients, it helps you feel more confident and perform at your peak.
                </p>

                <p class="mb-8">
                    With <b class="text-red-700">Penaril</b>, you get a <b class="text-red-700">powerful male enhancement formula</b> that supports growth, strength, and lasting stamina.
                </p>


            </div>
            <img src="/images/penaril/ICON.svg" alt="" class="mx-auto my-20">

            <div class="">

                <p class="mb-8">
                    Elevate your expectations with Penaril—the ultimate fusion of precision, science, and luxury,
                    designed to <b class="text-red-700">boost male vitality and unstoppable confidence</b> like never
                    before.
                </p>
            </div>


        </div>

        <div class="container px-5 md:px-6  pt-16 pb-28 md:py-36 max-w-[1080px]">
            <div class="mb-10 text-2xl font-semibold tracking-tight text-center">
                Critical Knowledge You Can't Afford to Miss!
            </div>
            <div class="px-5 mb-10 text-sm tracking-tight text-center md:text-xl">
                Penaril crushes the competition with its powerful three-step
                system.
            </div>
            <div class="flex flex-wrap justify-center gap-8 mb-10 md:flex-nowrap">
                <div class="max-w-[315px]">
                    <img src="/images/penaril/premium/65-STAGE-1.png" alt="">
                    <p class=" py-6 text-sm md:text-xl !leading-normal">
                        Penaril’s advanced formula <b class="text-red-700">supercharges blood flow</b>. This advanced formula elevates male
                        performance, maximizing strength and endurance.
                    </p>
                </div>

                <div class="max-w-[315px]">
                    <img src="/images/penaril/premium/65-STAGE-2.png" alt="">
                    <p class=" py-6 text-sm md:text-xl !leading-normal">
                        Penaril activates key <b class="text-red-700">T-Level boosters</b>, optimizing your body’s response and unlocking
                        <b class="text-red-700">greater energy, strength, and drive</b> to help you perform at your best.
                    </p>
                </div>

                <div class="max-w-[315px]">
                    <img src="/images/penaril/premium/65-STAGE-3.png" alt="">
                    <p class=" py-6 text-sm md:text-xl !leading-normal">
                        Penaril <b class="text-red-700">pushes your limits</b>, supporting expansion and growth for a noticeable <b class="text-red-700">boost in
                            power, endurance, and confidence</b> like never before.
                    </p>
                </div>


            </div>


        </div>
        <div class="container max-w-[800px] my-10 text-[20px]">
            <div class="text-4xl tracking-tighter text-center">
                <div class="font-semibold">PEN-EX and N.O.V.A. Technology</div>
                The Secret Of Penaril
            </div>

            <div class="h-[15px] bg-[#E4BB5B] my-10"></div>

            <div class="flex mb-10">
                <img src="/images/penaril/premium/pen-ex-icon.png" class="object-contain" alt="">
                <div class="ml-8">
                    <div class="text-[30px] font-semibold">
                        PEN-EX Technology
                    </div>
                    <div class="text-[14px] mb-4">(Penile Expansion
                        Technology)
                    </div>

                    <div class="w-[107px] bg-[#E4BB5B] rounded-full h-[5px]"></div>
                </div>
            </div>

            <p class="mb-6">Penaril developed the revolutionary <b class="text-red-700">PEN-EX Technology</b> to help improve
                <br class="hidden md:inline-block"> <b class="text-red-700">T-Levels, stamina, and
                    overall male performance.</b> </p>
            <p class="mb-10">Our formula is <b class="text-red-700">made with high-quality, powerful ingredients</b> that work together to boost
                blood flow and support natural growth for maximum results.
            </p>

            <div class="bg-[#EFEFEF] font-medium px-12 py-10 text-[19px]">
                <div class="mb-6 text-2xl font-semibold">Penaril’s PEN-EX
                    Technology has been shown to:
                </div>

                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">Open
                        up blood vessels to boost blood flow for maximum effect.</span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span
                            class="pl-4">Strengthen and extend the impact of blood flow enhancers.</span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span
                            class="pl-4">Maximize erection size for ultimate performance.</span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span
                            class="pl-4">Enhance hardness and lasting power for peak endurance.</span>
                </div>
                <div class="flex items-center">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span
                            class="pl-4">Increase muscles strength and stamina for powerful results.</span>
                </div>


            </div>


        </div>
        <div class="container max-w-[800px] my-10 text-[20px]">
            <div class="h-[15px] bg-[#E4BB5B] my-10"></div>

            <div class="flex mb-10">
                <img src="/images/penaril/premium/nova-icon.png" class="object-contain" alt="">
                <div class="ml-8">
                    <div class="text-[30px] font-semibold">
                        N.O.V.A.
                    </div>
                    <div class="text-[14px] mb-4">(Natural Optimization for
                        Vascular Amplification Technology)
                    </div>

                    <div class="w-[107px] bg-[#E4BB5B] rounded-full h-[5px]"></div>
                </div>
            </div>


            <p class="mb-6"><b class="text-red-700">N.O.V.A. Technology</b> combines the power of natural PDE-5 inhibitors and vasodilators
                to create the right conditions for <b class="text-red-700">maximum growth</b>.
            </p>
            <p class="mb-10">We formulated the perfect balance of <b class="text-red-700">T-Level boosters</b> and nitric oxide enhancers to
                work together, helping you achieve results faster with noticeable <b class="text-red-700">gains in size and firmness</b>.
            </p>

            <div class="bg-[#EFEFEF] font-medium px-12 py-10 text-[19px]">
                <div class="mb-6 text-2xl font-semibold">Penaril’s N.O.V.A.
                    Technology has been shown to:
                </div>

                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">
                        Amplify and sustain <b class="text-red-700">peak T-Levels</b> for maximum performance.
                    </span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">
                        Prevent the breakdown of key growth compounds.
                    </span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">
                        Boost stamina and endurance to <b class="text-red-700">unmatched levels</b>.
                    </span>
                </div>
                <div class="flex items-center mb-5">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">
                        Enhance retention and improve absorption for <b class="text-red-700">optimal results</b>.
                    </span>
                </div>
                <div class="flex items-center">
                    <img src="/images/penaril/premium/checkmark-icon.png" alt="" class="size-4"><span class="pl-4">
                        Increase sensitivity and responsiveness for greater satisfaction.
                    </span>
                </div>
            </div>


        </div>

        <div class="container">
            <div class="mb-8 text-2xl font-semibold tracking-tight text-center md:text-3xl">
                What is inside Penaril
            </div>
        </div>
        <div class="container max-w-[1300px] grid md:grid-cols-3 gap-8">
            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/35-long-jack.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Long Jack
                    </div>

                    <div class="md:leading-6">
                        Long Jack is known as <b class="text-red-700">“nature’s gift for men”</b>, packed with powerful
                        natural compounds that <b class="text-red-700">support peak male performance</b> and endurance.
                    </div>
                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/KSM-66.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        KSM-66®
                    </div>

                    <div class="md:leading-6">
                        KSM-66® delivers a <b class="text-red-700">strong boost to T-Levels and vitality</b>, helping
                        men experience a <b class="text-red-700">rapid surge in strength and endurance</b> for maximum
                        performance.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/FENUGREEK.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Fenugreek
                    </div>

                    <div class="md:leading-6">
                        Fenugreek is one of the most underrated yet powerful male enhancement ingredients. While
                        commonly used in cooking, Fenugreek is also recognized as one of the world’s <b
                                class="text-red-700">best natural T-Level boosters</b>.
                    </div>


                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/ZMA.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        ZMA
                    </div>

                    <div class="md:leading-6">
                        ZMA is a <b class="text-red-700">powerful combination of essential vitamins and minerals</b> that support T-Level
                        production and energy. With the right blend of Zinc and Magnesium Aspartate, along with
                        other key compounds like Long Jack, KSM-66®, and Fenugreek, ZMA helps sustain <b
                                class="text-red-700">long-term male enhancement results</b>.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/L-ARGININE.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        L-Arginine
                    </div>

                    <div class="md:leading-6">
                        L-Arginine is an amino acid that plays a key role in <b class="text-red-700">boosting
                            circulation and improving blood flow</b>. It helps support natural nitric oxide production,
                        leading to enhanced <b class="text-red-700">performance and endurance</b>.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <picture>
                    <source srcset="/images/penaril/premium/HORNY-GOAT-WEED.webp" type="image/webp">
                    <img src="/images/penaril/premium/HORNY-GOAT-WEED.png" fetchpriority="low" alt=""
                         class="min-h-[198px]">
                </picture>

                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        HGW
                    </div>
                    <div class="md:leading-6">
                        HGW is widely known for its ability to <b class="text-red-700">support energy, stamina, and peak
                            performance</b>. This natural powerhouse helps <b class="text-red-700">increase endurance
                            and strength</b>, giving you the extra edge when you need it most.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/TRIBULUS%20TERRESTRIS.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Tribulus Terrestris
                    </div>

                    <div class="md:leading-6">
                        Used for centuries in traditional herbal medicine, Tribulus Terrestris is <b
                                class="text-red-700">one of the most powerful natural enhancers</b>. It has been a staple in
                        Ayurveda and Chinese remedies for supporting <b class="text-red-700">male vitality and
                            strength</b>.
                    </div>


                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Tribulus%20Alatus.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Tribulus Alatus
                    </div>

                    <div class="md:leading-6">
                        Tribulus Alatus is a lesser-known but <b class="text-red-700">highly effective natural
                            booster</b> that has been used in Ayurveda and Middle Eastern medicine for generations. It
                        supports <b class="text-red-700">energy, endurance, and male performance</b>.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/MACA%20ROOT.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Maca Root
                    </div>

                    <div class="md:leading-6">
                        Maca is a potent natural herb that helps <b class="text-red-700">boost stamina and
                            performance</b>. It has been used for centuries to support <b class="text-red-700">energy
                            levels, endurance, and confidence</b>.
                    </div>


                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Mucuna%20Pruriens.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Mucuna Pruriens (Velvet Bean)
                    </div>

                    <div class="md:leading-6">
                        Mucuna Pruriens is a key herb used in traditional African treatments, known for its ability to
                        <b class="text-red-700">boost male vitality and performance</b>, while also supporting <b
                                class="text-red-700">natural growth and strength</b>.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/White%20Button%20Mushroom.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        White Button Mushroom
                    </div>

                    <div class="md:leading-6">
                        The Scottish White Button Mushroom is recognized as one of the most potent natural
                        enhancers. It has been shown to help men experience <b class="text-red-700">longer-lasting
                            endurance and peak male performance</b>.
                    </div>


                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Guarana.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Guarana
                    </div>

                    <div class="md:leading-6">
                        Native to the Amazon, Guarana has been used since ancient times to support <b
                                class="text-red-700">energy, stamina, and male vitality</b>.
                    </div>

                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Shilajit.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Shilajit
                    </div>

                    <div class="md:leading-6">
                        Shilajit is a powerful natural compound containing <b class="text-red-700">key minerals and growth-supporting
                            elements</b> like fulvic acid and zinc, helping to <b class="text-red-700">enhance endurance
                            and overall male performance</b>.
                    </div>
                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Panax%20Ginseng.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Panax Ginseng
                    </div>

                    <div class="md:leading-6">
                        Panax Ginseng is one of the world’s <b class="text-red-700">most effective male performance
                            boosters</b>. It supports <b class="text-red-700">energy, endurance, and peak strength</b>,
                        especially in its purest form.
                    </div>


                </div>


            </div>

            <div class="pb-5 max-w-[430px] text-sm">

                <img src="/images/penaril/premium/Bioperine.png" alt="">
                <div class="py-5 ">
                    <div class="mb-4 text-xl font-bold">
                        Bioperine
                    </div>
                    <div class="md:leading-6">
                        Studies show that <b class="text-red-700">Bioperine enhances nutrient absorption and bioavailability</b> by up to
                        200%, making it a key component in <b class="text-red-700">maximizing performance and
                            results</b>.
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
                            $product_1 = Yii::$app->params['penaril_elite_1_month_o3'];
                            $product_2 = Yii::$app->params['penaril_ultimate_1_month_o3'];
                            $product_3 = Yii::$app->params['penaril_ultimate_3_months_o3'];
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

                <div class="container max-w-[1200px] mx-auto" id="order_step_two_a">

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
                                       data-days="21"
                                       data-days2="28"
                                       data-normal_amount="400"
                                       data-save_amount="190"
                                       data-level="Intermediate Expansion Level"
                                       value="penaril_elite_1_month_o3"
                                       id="product_1">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_1">
                                    <img src="/images/order/penaril/4-30-2025/s3-1.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/4-30-2025/s3-1-selected.png"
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
                                       data-days="21"
                                       data-days2="28"
                                       data-normal_amount="520"
                                       data-save_amount="280"
                                       data-level="Superior Expansion Level"
                                       value="penaril_ultimate_1_month_o3"
                                       id="product_2">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_2">
                                    <img src="/images/order/penaril/4-30-2025/s3-2.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/4-30-2025/s3-2-selected.png"
                                         alt=""
                                         class="product_selected">
                                </label>
                            </div>

                            <div class="mb-12 md:mb-14 pt-4">
                                <div class="flex items-center justify-center">
                                    <img src="/images/order/star.png" alt="">
                                    <span class="font-semibold text-[#DE0000] text-[25px] md:text-3xl mx-4">Limited Time Offer </span>
                                    <img src="/images/order/star.png" alt="">
                                </div>
                                <div class="text-center font-semibold text-[18px] md:text-3xl pt-px">
                                    Buy 2 Months Get 1 Free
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
                                       data-month="3"
                                       data-month_text="three-months"
                                       data-days="77"
                                       data-days2="77"
                                       data-normal_amount="640"
                                       data-save_amount="370"
                                       data-level="Maximum Expansion Level"
                                       value="penaril_ultimate_3_months_o3"
                                       id="product_3">
                                <label class="btn btn-outline-primary cursor-pointer"
                                       for="product_3">
                                    <img src="/images/order/penaril/4-30-2025/s3-3.png"
                                         alt=""
                                         class="product_normal">
                                    <img src="/images/order/penaril/4-30-2025/s3-3-selected.png"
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
    $('#terms_text .days').text(days);
    $('#terms_text .days2').text(days2);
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
        $('#order_summary, #order_step_two_a, #order_step_three, #choose_options, #order_footer, #order_summary').show();
        $('html, body').animate({ scrollTop: $('#order_step_two_a').offset().top - 50 }, 200);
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