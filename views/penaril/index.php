<?php
use yii\helpers\Url;

$this->title = Yii::$app->params['SiteName'];
$this->params['meta_description'] = 'Penaril Description';
$this->params['meta_keywords'] = 'Keywords';
$this->params['meta_canonical'] = NULL;
$this->params['data'] = [
    'body_class'  => '',
    'header_class'  => 'ml-0',
];
?>
<style>
    footer{
        display:none;
    }

</style>

<script src="
https://cdn.jsdelivr.net/npm/wowjs@1.1.3/dist/wow.min.js
"></script>
<link href="
https://cdn.jsdelivr.net/npm/wowjs@1.1.3/css/libs/animate.min.css
" rel="stylesheet">
<script>
    new WOW().init();
</script>

<div x-data="{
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
 event.target.classList.add('hidden')
                   const elementPosition = element.getBoundingClientRect().top + window.pageYOffset - 100;
                      window.scrollTo({
        top: elementPosition,
        behavior: 'smooth'
    });
              }
    }" @scroll.window="checkIfInView()" class="font-poppins pb-20">



    <div class="text-center text-xl md:text-[30px] font-semibold md:font-bold text-white bg-gradient-to-b from-[#444444] to-[#141414] py-8 px-2">
        The Ultimate Upgrade in Advanced Male Performance for 2026
        <br>
        <span class="text-sm md:text-[16px]">
            Support for bigger-feeling confidence and performance*
        </span>
    </div>



    <div class="container">
        <div class="grid md:grid-cols-2 items-end pt-5 md:pt-10">

            <div class="col-span-1">
                <picture>
                    <source srcset="/images/penaril/PRODUCT.webp" type="image/webp">
                    <img src="/images/penaril/PRODUCT.png" alt="" class="min-h-[226px]">
                </picture>
            </div>

            <div class="col-span-1">

                <h1 class="md:text-left md:text-xl py-6 md:pt-0">
                    Powered by clinically studied ingredients designed for advanced penis support, circulation, stamina, and confidence — helping men experience a fuller, firmer, bigger-feeling performance when it matters most.
                </h1>

                <div class="relative bg-[#f2f2f2] md:bg-transparent -mx-[1rem] md:mx-0 py-10 md:py-0">
                    <div class="hidden md:block absolute h-[120%] w-[200%] top-[-10%] left-[-100%] z-[-1] bg-[#f2f2f2]"></div>

                    <ul class="list-none text-black md:mt-10 text-base md:text-[20px] pl-5 pr-2 md:pr-0 md:pl-0  leading-[1.5] ">

                        <li class="pb-6">
                            <div class="flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png" alt="">
                                    <span>
                                        Next-Level Penis Performance Support
                                    </span>
                            </div>
                            <p class="ml-8 text-sm">Supports firmness, responsiveness, and confidence-driven performance</p>
                        </li>
                        <li class="pb-6">
                            <div class="flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png" alt="">
                                    <span>
                                        Exclusive PEN-EXT™ Advanced Penile Support System
                                    </span>
                            </div>
                            <p class="ml-8 text-sm">Designed to support firmness-related and fuller-feeling performance</p>
                        </li>
                        <li class="pb-6">
                            <div class="flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png" alt="">
                                    <span>
                                        N.O.V.A™ Technology
                                    </span>
                            </div>
                            <p class="ml-8 text-sm">Supports healthy circulation and consistency for bigger-feeling results</p>
                        </li>
                        <li class="pb-6">
                            <div class="flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png" alt="">
                                    <span>
                                        23 Elite Ingredients
                                    </span>
                            </div>
                            <p class="ml-8 text-sm">Formulated to support confident, powerful male performance</p>
                        </li>

                        <li class="hidden flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png"
                                 alt=""><span>
                                 Next-Level Performance Support*
                                 </span>
                        </li>
                        <li class="hidden flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png"
                                 alt=""><span>
                                 Exclusive PEN-EX™ system for firmness-related performance
                                 </span>
                        </li>
                        <li class="hidden flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png"
                                 alt=""><span>
                                 N.O.V.A™ technology supports circulation and consistency
                                 </span>
                        </li>
                        <li class="hidden flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                            <img src="/images/penaril/Group%201106.png"
                                 alt=""><span>
                                 23 elite ingredients for confident male performance
                                 </span>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>





    <div class="container">
    
            <div class="text-xs italic text-center mt-16 mx-auto">
                Individual results may vary. This product is not intended to diagnose, treat, cure, or prevent any disease.
            </div>
        <div class="flex items-center justify-center mt-20 mb-16">
            <img src="/images/penaril/usa_icon_check.png" alt="" class="max-w-[51px] md:max-w-fit mr-5">
            <div class="text-red-700 text-base font-semibold md:text-2xl md:font-bold">
                <br><span class="font-medium">Built for men who value <span class="font-bold">advanced enhancement support,</span> confidence, and quality — 
                <br class="hidden md:block">manufactured in an FDA-registered, cGMP-certified facility</span>
            </div>
        </div>
    </div>




    <div class="text-center">
        <div class="border-4 inline-block border-gray-300 w-32"></div>
    </div>


    <div class="text-center font-bold text-xl md:text-[30px] mt-16 md:mt-32  mb-16">
        Penaril isn’t your average men’s performance formula.
    </div>





    <div class="container max-w-[880px]  md:pt-20  md:text-[20px]" id="target-q1">
        <div class="wow fadeInUp " data-wow-duration="2s">

            <p class="mb-16">
                A next-generation enhancement support system built to support fuller-feeling, firmer performance and confident presence when it counts.
            </p>

            <p class="font-bold mb-16">
                Discover the 7 breakthrough advantages that make Penaril a top choice for men who refuse to settle.
            </p>

            <div @click="document.getElementById('q_spacer').classList.remove('hidden'); scrollToSection('target-q2');"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>

        </div>
        <div class="wow fadeInUp hidden "
             data-wow-duration="2s"
             id="target-q2">

            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">1</div>
            </div>

            <p class="mb-16">
                With 23 elite performance ingredients and multiple advanced support systems, 
                Penaril is built to support firmness, fullness, and sexual confidence — helping men feel stronger, fuller, and more commanding where it counts.
            </p>

            <div @click="scrollToSection('target-q3')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>

        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q3">

            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">2</div>
            </div>
            <p class="mb-5">
                Perfected over 24 years using clinical-inspired performance principles, Penaril was crafted to deliver high-potency support for male vitality and intimate function.
            </p>
            <p class="mb-16">
                This full-strength system is now available over the counter, helping men 
                <b class="text-red-700">promote firmness, improve stamina, and enhance sexual performance with confidence.</b>
           </p>

            <div @click="scrollToSection('target-q4')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>

        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q4">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">3</div>
            </div>
            <p class="mb-5">
                <b class="text-red-700">In 2025, a major formulation advancement marked Penaril’s final phase of development — 
                refining it into a next-generation performance support system designed to elevate male vitality and confidence.</b>
            </p>

            <div @click="scrollToSection('target-q5')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>
        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q5">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">4</div>
            </div>
            <p class="mb-5">Due to the exclusivity of Penaril’s extra-rare ingredients,
                it is <b class="text-red-700">NOT SOLD ON AMAZON.</b> </p>
            <p class="mb-5">Penaril is ONLY formulated in <b class="text-red-700">FDA-registered</b> facilities and
                laboratories and shipped directly to you. </p>
            <p class="mb-16">The <b class="text-red-700">extremely rare ingredients</b> are harvested only twice per
                year, leading to EXTREMELY low inventory year-round.</p>

            <div @click="scrollToSection('target-q6')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>
        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q6">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">5</div>
            </div>
            <p class="mb-5">
                <b class="text-red-700">Penaril is powered by the proprietary PEN-EX performance complex.</b>
            </p>

            <p class="mb-5">This advanced support system is built to promote firmer-feeling performance, fuller-feeling presence, and dominant sexual confidence — for men who demand intensity when it matters most
            </p>

            <p class="mb-16 hidden">
                This optimized synergy helps support 
                <b class="text-red-700">increased blood flow and pressure within erectile tissue, </b>
                promoting an immediate upgrade in 
                <b class="text-red-700">firmness, fullness, and overall erection power.</b>
            </p>

            <div @click="scrollToSection('target-q7')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>
        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q7">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">6</div>
            </div>
            <p class="mb-5">
                Alongside PEN-EX™, Penaril features the N.O.V.A™ system (Natural Optimization for Vascular Amplification).
            </p>

            <p class="mb-5">
                <b class="text-red-700">N.O.V.A™ works in concert with PEN-EX™ to support circulation, stamina, 
                and responsiveness — helping promote consistent, firmer-feeling performance and a stronger sense of presence.</b>
            </p>

            <p class="mb-16"> 
                This system uses standardized botanical extracts studied for their role in supporting healthy hormonal balance within normal ranges, contributing to vitality, drive, and confidence.
            </p>

            <div @click="scrollToSection('target-q8')"
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>
        </div>

        <div class="wow fadeInUp hidden"
             data-wow-duration="2s"
             id="target-q8">
            <div class="w-full h-[1px] bg-[#CFCFCF] relative my-20 text-[20px]">
                <div class="bg-[#CFCFCF] rounded-full w-[30px] h-[30px]  font-bold text-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">7</div>
            </div>
            <p class="mb-5">
                From ingredient selection to formulation refinement, Penaril was developed without compromise.
            </p>
            <p class="mb-16">
                Substantial investment in research and quality allowed the creation of an advanced, 
                high-end performance supplement designed to support confidence, stamina, and male vitality at an elevated level.
            </p>

            <div @click="document.getElementById('q_spacer').remove(); scrollToSection('target-q9'); "
                 class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                NEXT
            </div>
        </div>
        <div class="h-[30vh] hidden" id="q_spacer"></div>

    </div>






    <div id="target-q9" class="hidden wow fadeInUp"
         data-wow-duration="2s">
        <div class="text-center mt-32 mb-16">
            <div class=" text-xl md:text-2xl font-bold">Why Did We Create the Most Superior <br>
                Male Performance Pill Ever? </div><br><br>

            <div class=" text-xl md:text-2xl font-bold">Because…</div><br><br>

            <div class=" text-xl md:text-2xl font-bold">
                We surveyed 1,000 women about what they secretly want from a man — here’s what they confessed…
            </div>
        </div>


        <div class="container  pb-20 text-[19px] max-w-[1200px]" >
            <div class="grid md:grid-cols-12 gap-10 md:gap-20">
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <picture>
                            <source srcset="/images/penaril/p1.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''"
                                 src="/images/penaril/p1.png" alt="image"
                                 class="mx-auto min-h-[223px] w-full transition-transform duration-1000" loading="lazy">
                        </picture>
                    </div>
                    <div class="text-white p-5 flex flex-col justify-between gap-2 place-items-center ">
                        <p class="text-lg font-semibold">Many women say confidence and presence matter more than anything else in the bedroom.</p>
                        <p class="text-base mt-3 italic">Healthy masculinity and self-assurance are consistently rated as top traits.</p>
                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <picture>
                            <source srcset="/images/penaril/p2.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''"
                                 src="/images/penaril/p2.png" alt="image"
                                 class="mx-auto min-h-[223px] w-full transition-transform duration-1000" loading="lazy">
                        </picture>
                    </div>
                    <div class="text-white p-5 flex flex-col justify-between gap-2 place-items-center ">
                        <p class="text-lg font-semibold">Women often associate passion, energy, and attentiveness with a more satisfying experience.</p>
                        <p class="text-base mt-3 italic">Relationship research supports this across age groups.</p>
                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <picture>
                            <source srcset="/images/penaril/p3.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''"
                                 src="/images/penaril/p3.png" alt="image"
                                 class="mx-auto min-h-[223px] w-full transition-transform duration-1000"
                                 loading="lazy">
                        </picture>
                    </div>
                    <div class="text-white p-5 flex flex-col justify-between gap-2 place-items-center ">
                        <p class="text-lg font-semibold">Communication and chemistry are linked to more fulfilling intimacy for most women.</p>
                        <p class="text-base mt-3 italic">Experts emphasize emotional connection over physical attributes.</p>
                    </div>
                </div>
                <div class="md:col-start-3 md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)]">
                    <div class="relative overflow-hidden">
                        <picture>
                            <source srcset="/images/penaril/p4.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''"
                                 src="/images/penaril/p4.png" alt="image"
                                 class="mx-auto min-h-[223px] w-full transition-transform duration-1000" loading="lazy">
                        </picture>
                    </div>
                    <div class="text-white p-5 flex flex-col justify-between gap-2 place-items-center ">
                        <p class="text-lg font-semibold">A surprising number of women say that a partner’s energy, stamina, and enthusiasm affect overall satisfaction.</p>
                        <p class="text-base mt-3 italic">It’s about how you show up — not what you’re born with.</p>
                    </div>
                </div>
                <div class="md:col-span-4 d-flex  bg-black  shadow-[0px_4px_4px_rgba(0,0,0,0.25)] ">
                    <div class="relative overflow-hidden">
                        <picture>
                            <source srcset="/images/penaril/p5.webp" type="image/webp">
                            <img x-ref="image" :class="visible ? 'animate-zoom-out' : ''"
                                 src="/images/penaril/p5.png" alt="image"
                                 class="mx-auto min-h-[223px] w-full transition-transform duration-1000" loading="lazy">
                        </picture>
                    </div>
                    <div class="text-white p-5 flex flex-col justify-between gap-2 place-items-center ">
                        <p class="text-lg font-semibold">Women consistently report that confidence leads to better intimacy for both partners.</p>
                        <p class="text-base mt-3 italic">When a man feels at his best, the experience improves for everyone.</p>
                    </div>
                </div>
            </div>
            <div class="text-xs italic lg:text-center mt-16 mx-auto">
                *Based on a voluntary internal survey of over 1,000 women. 
                <br class="hidden md:block">Results reflect individual opinions and experiences only and do not represent guaranteed or expected outcomes. 
                <br>Individual results may vary.
            </div>
        </div>

        <div class="container md:text-[20px] max-w-[900px]">
            <hr>
            <br>
            <br>
            <div>
                <h2 class="text-center text-lg md:text-[26px] my-10 md:my-20 font-semibold">
                    Penaril represents the pinnacle of men’s luxury supplementation.
                </h2>
                <div class="tracking-[-0.3px]">
                    <p class="mb-8 italic">
                        A premium, high-quality formula developed using research-studied ingredients for the sophisticated man who values refinement, confidence, and performance.
                    </p>

                    <p class="mb-8">
                        Penaril is designed to support male vitality, stamina, and sexual confidence — delivering a refined performance experience without compromise.
                    </p>
                </div>

            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">

            <div class="tracking-[-0.3px]">
                <p class="mb-8 italic">
                    Each ingredient in Penaril is selected for quality and enhanced bioavailability, forming a refined support system for male vitality and confidence.
                </p>

                <p class="mb-8">
                    The proprietary blend works together to support circulation, stamina, and reliable performance when it matters most.
                </p>
            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">
            <div class="tracking-[-0.3px]">

                <p class="mb-8 italic">
                    The formula’s botanicals and adaptogens are included for their research-backed 
                    role in supporting libido, desire, and male vitality — promoting confidence and engagement when it matters most.
                </p>

                <p class="mb-8">
                    Penaril also supports healthy testosterone balance, helping maintain consistent drive and energy as part of an active lifestyle.
                </p>
            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto w-[86px]" loading="lazy">
            <div class="tracking-[-0.3px]">

                <p class="mb-8">
                    Designed for discerning men who value discretion and exclusivity, 
                    Penaril goes beyond ordinary performance supplements to reflect a refined approach to male vitality and confidence.
                </p>

                <p class="mb-8 italic">
                    Elegantly packaged and thoughtfully crafted, Penaril is made to complement a sophisticated lifestyle — 
                    delivering a premium experience that prioritizes confidence, presence, and quality.
                </p>

                <p class="mb-8">
                    With Penaril, men gain access to advanced performance support focused on consistency, assurance, and elevated confidence when it matters most.
                </p>

            </div>
            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">

            <div class="tracking-[-0.3px]">
                <p class="mb-8"> 
                    Raise your standards with Penaril — a precision-engineered, scientifically driven luxury formula designed to support 
                    <b class="text-red-700">peak male confidence, powerful presence, and commanding sexual energy with firmer-feeling performance and fuller-feeling intensity.</b>                    
                </p>
            </div>

            <div class="text-center my-24 md:my-48">
                <h2 class="mt-20 mb-10 md:my-20 text-xl md:text-3xl font-bold">
                    Are you ready to elevate your confidence, stamina, and sexual wellness to the next level?
                </h2>

                <a href="/penaril/premium" class="block md:inline-block bg-black text-white rounded-full py-3 px-10 md:px-32">Start My Journey Now</a>
            </div>

            <div class="mt-20 italic text-center" style="font-size: 12px;">
                Key ingredients in Penaril have been studied for their association with certain performance-support outcomes. 
                <br class="hidden md:block">Results described are based on published research regarding individual ingredients only and do not refer to the finished product.
                <br class="hidden md:block">Penaril itself has not been evaluated in clinical studies. This product is a dietary supplement and is not intended to diagnose, treat, cure, or prevent any disease
                <br>Individual results may vary.
            </div>
        </div>
        
    </div>
</div>

<script>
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

