<?php
use yii\helpers\Url;

$this->title = Yii::$app->params['SiteName'];
$this->params['meta_description'] = 'Penaril Description';
$this->params['meta_keywords'] = 'Keywords';
$this->params['meta_canonical'] = NULL;
$this->params['layout'] = 'surgery';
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
    <div class="py-13 md:py-6 bg-gradient-to-b from-[#404040] to-black">
        <div class="container">
            <div class="text-center text-white font-semibold tracking-tight text-[30px] md:text-4xl">
                Thinking About Penis Enlargement Surgery?
            </div>

        </div>
    </div>
    <div class="py-13 md:py-20 bg-[#F2F2F2]">
        <div class="container">
            <div class="max-w-[1100px] mx-auto">
                <div class="font-semibold tracking-tight text-[#B01212] text-xl md:text-2xl">
                    Don’t Risk Your Manhood or Throw Away Thousands Before You Read This
                </div>
                <div class="text-[#171717] tracking-tight md:text-lg pt-8 md:pt-13">
                    <div>
                        Thinking about penis enlargement surgery or those sketchy pumps? STOP. The shocking truth is that these “miracle fixes” can leave you with devastating side effects—botched results, painful recovery, and even PERMANENT DAMAGE that can ruin your life. Surgeons won’t tell you this…but many men regret it for the rest of their lives.
                    </div>
                    <div class="py-5">
                        Why gamble with your most important asset—when there’s a safer, smarter way that men everywhere are finally discovering?
                        <span class="text-black font-semibold">Before you go under the knife, find out why experts say you should ALWAYS try the leading pill solution first—no risk, no pain, no horror stories.</span>
                    </div>
                    <div>
                        Don’t become another surgery horror story. <br>
                        Continue below to see why these pills are the  <br class="hidden md:inline-block">
                        real game changer—before it’s too late!
                    </div>
                </div>
            </div>

        </div>

    </div>
    <div class="py-13 md:py-20 bg-white">
        <div class="container">
            <div class="max-w-[1100px] mx-auto">
                <div class="text-black font-semibold tracking-tight text-2xl md:text-[30px] pb-8 md:pb-13">
                    Still Considering Surgery? Here’s Why Thousands Are Choosing Penaril Instead…
                </div>
                <div class="bg-[#E8E4D9] py-8 px-4 md:p-8 text-black md:text-lg tracking-tight">
                    <div>
                        Before you risk your body and your future on the operating table, discover why more men are ditching the knife for Penaril—the cutting-edge supplement changing everything about male enhancement. Penaril is clinically formulated to give you real size, power, and confidence, <span class="font-bold underline">no surgery required.</span>
                    </div>
                    <div class="pt-5">
                        This isn’t your run-of-the-mill supplement. Penaril harnesses breakthrough <span class="font-bold">PEN-EX™ and N.O.V.A.™ technologies</span>, targeting rapid, natural growth, increased girth, and explosive stamina. Imagine impressive results without the agony, danger, or horror stories tied to surgery.
                    </div>
                    <div class="py-5">
                        <span class="font-bold">No risk. No scars. No downtime.</span> Just real results, backed by science and trusted by men who refuse to gamble with their manhood.
                    </div>
                    <div>
                        Why put your most important asset on the line? Try Penaril first and experience the transformation—<span class="font-bold">without ever stepping foot in an operating room.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="py-13 md:py-20 bg-[#F2F2F2]">
        <div class="container">
            <div class="max-w-[1100px] mx-auto">
                <div class="text-black font-semibold tracking-tight pb-8 md:pb-13 text-2xl md:text-[30px]">
                    Why thousands are choosing Penaril over risky surgery:
                </div>
                <div class="text-[#171717] md:text-lg tracking-tight">
                    <div class="flex items-center">
                        <span class="bg-black text-white text-[30px] md:text-4xl font-semibold tracking-tight w-[50px] h-[58px] md:h[65px] flex items-center justify-center">1</span>
                        <span class="text-black font-semibold tracking-tight ms-3 text-xl md:text-2xl">Unlock true, lasting growth:</span>
                    </div>
                    <div class="pt-4">
                        Penaril works from within to help naturally expand penile tissue and boost blood flow—so you get size you can actually see and feel.
                    </div>
                    <div class="h-px w-full bg-[#171717] my-8"></div>
                    <div class="flex items-center">
                        <span class="bg-black text-white text-[30px] md:text-4xl font-semibold tracking-tight w-[50px] h-[58px] md:h[65px] flex items-center justify-center">2</span>
                        <span class="text-black font-semibold tracking-tight ms-3 text-xl md:text-2xl">Get clear results, not empty promises:</span>
                    </div>
                    <div class="pt-4">
                        Consistent use means your results don’t just vanish—they stick around for the long run.
                    </div>
                    <div class="h-px w-full bg-[#171717] my-8"></div>
                    <div class="flex items-center">
                        <span class="bg-black text-white text-[30px] md:text-4xl font-semibold tracking-tight w-[50px] h-[58px] md:h[65px] flex items-center justify-center">3</span>
                        <span class="text-black font-semibold tracking-tight ms-3 text-xl md:text-2xl">Experience next-level performance:</span>
                    </div>
                    <div class="pt-4">
                        Supercharge stamina, skyrocket your recovery, and dominate every encounter with total confidence.
                    </div>
                    <div class="h-px w-full bg-[#171717] my-8"></div>
                    <div class="flex items-center">
                        <span class="bg-black text-white text-[30px] md:text-4xl font-semibold tracking-tight w-[50px] h-[58px] md:h[65px] flex items-center justify-center">4</span>
                        <span class="text-black font-semibold tracking-tight ms-3 text-xl md:text-2xl">Erase anxiety and unleash your best self:</span>
                    </div>
                    <div class="pt-4">
                        Crush performance nerves and mental barriers—Penaril helps you feel unstoppable when it matters most.
                    </div>
                </div>
                <div class="bg-[#E8E4D9] px-4 md:px-8 py-8 mt-13 md:text-lg">
                    <div>
                        With Penaril, you get the power, confidence, and size you’ve always wanted—without the fear, the scars, or the sky-high price tag.
                    </div>
                    <div class="py-8">
                        Thousands of men have already made the switch. Don’t get left behind.
                    </div>
                    <div>
                        Take control of your manhood the smart way. Continue below to discover the Penaril advantage and start your transformation today.
                    </div>
                </div>
                <div @click="scrollToSection('target-q0'); " class="text-white text-base font-medium py-3 md:py-4 mx-auto rounded-full cursor-pointer bg-black text-center max-w-[410px] mt-8 md:mt-13">
                    TRY PENARIL BEFORE SURGERY
                </div>
            </div>
        </div>
    </div>
    <div id="target-q0" class="hidden wow fadeInUp">
        <div class="text-center  text-[25px] md:text-[30px] font-semibold md:font-bold text-white bg-gradient-to-b from-[#444444] to-[#141414] py-8 px-2">
            The Most Superior Penis Enlargement Pill of 2025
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

                    <h1 class="text-lg text-center md:text-left md:text-xl font-bold py-6 md:py-0">The ONLY Scientifically Validated, Clinically Tested and
                        Proven, Penis Transformation Pill</h1>

                    <div class="relative bg-[#f2f2f2] md:bg-transparent -mx-[1rem] md:mx-0 py-10 md:py-0">
                        <div class="hidden md:block absolute h-[120%] w-[200%] top-[-10%] left-[-100%] z-[-1] bg-[#f2f2f2]"></div>
                        <ul class="list-none text-black md:mt-10 text-base md:text-[20px] pl-5 pr-2 md:pr-0 md:pl-0  leading-[1.5] ">
                            <li class="flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png"
                                     alt=""><span>10X Faster, Stronger Results</span>
                            </li>
                            <li class="flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png"
                                     alt=""><span>Exclusive PEN-EX complex delivers unmatched penis growth.</span>
                            </li>
                            <li class="flex items-start md:items-center pb-6 gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png"
                                     alt=""><span>Featuring N.O.V.A. technology to boost blood flow for peak performance.</span>
                            </li>
                            <li class="flex items-start md:items-center gap-5 md:gap-2 md:pr-10 ">
                                <img src="/images/penaril/Group%201106.png"
                                     alt=""><span>Packed with 28 powerful ingredients for the most dramatic penis growth transformation.</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <div class="container">
            <div class="flex items-center justify-center mt-20 mb-16">
                <img src="/images/penaril/usa_icon_check.png" alt="" class="max-w-[51px] md:max-w-fit mr-5">
                <div class="text-red-700 text-base font-semibold md:text-2xl md:font-bold">Proven to add
                    MASSIVE size Manufactured in an FDA-approved facility
                </div>
            </div>
        </div>
        <div class="text-center">
            <div class="border-4 inline-block border-gray-300 w-32"></div>
        </div>

        <div class="text-center font-bold text-xl md:text-[30px] mt-16 md:mt-32  mb-16">
            Penaril is not your “everyday” men’s performance supplement.
        </div>

        <div class="container max-w-[880px]  md:pt-20  md:text-[20px]" id="target-q1">
            <div class="wow fadeInUp " data-wow-duration="2s">

                <p class="mb-16">It is a <span class="text-red-700 font-bold">revolutionary penile expansion</span>
                    formulation, that is the most superior in its class for
                    delivering <span class="text-red-700 font-bold">dramatic penis transformation.</span>
                </p>
                <p class="font-bold mb-16">Learn the 7 Reasons that Separate Penaril<br>
                    From every other penis enhancement pill on the market
                    today</p>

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
                    With <span class="text-red-700 font-bold">25 super-ingredients</span>,
                    multiple penile expansion technologies, and a completed trio
                    of penis-enhancing supplements, all designed with
                    ingredients <span class="text-red-700 font-bold">scientifically validated for proven penile
                        growth.</span></p>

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
                <p class="mb-5">For 24 years, <b class="text-red-700">Penaril</b> was in development and intended as a
                    <b class="text-red-700">PRESCRIPTION ONLY</b> supplement due to its extremely high
                    potency. </p>
                <p class="mb-16">As of <b class="text-red-700">2025</b>, Penaril is available<b class="text-red-700">
                        WITHOUT A PRESCRIPTION!</b>
                    You’re getting the original Penaril formula that was
                    originally intended as prescription-strength that millions
                    of men have used to get <b class="text-red-700">MASSIVE increases in erection
                        size.</b></p>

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
                <p class="mb-5">The breakthrough formulation that was discovered in 2024 led
                    to the final phase development of <b class="text-red-700">Penaril</b>, which led to the
                    <b class="text-red-700">breakthrough penis-enhancing effects</b> of Penaril’s scientific
                    formulation. </p>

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
                <p class="mb-5">Penaril is ONLY formulated in <b class="text-red-700">FDA-approved</b> facilities and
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
                <p class="mb-5">Penaril is the only supplement to use the cutting-edge
                    technology PEN-EX. </p>
                <p class="mb-5">PEN-EX was created to <b class="text-red-700">dramatically increase peak erection
                        size and hardness</b>, using the premium combination of nitric
                    oxide boosters and PDE-5 inhibitors. </p>
                <p class="mb-16">This chain reaction causes a significant <b class="text-red-700">increase in blood
                        volume,</b> and pressure in the cavernous spaces of the penis,
                    causing an <b class="text-red-700">immediate increase in size and hardness.</b></p>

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
                <p class="mb-5">Besides PEN-EX, Penaril also contains N.O.V.A (Natural
                    Optimization for Vascular Amplification). </p>
                <p class="mb-5">N.O.V.A pushes the boundaries of PEN-EX even further,
                    <b class="text-red-700">promoting an even greater explosive increase in penile
                        tissue expansion</b> and density, leading to noticeable
                    <b class="text-red-700">increases in erection size, hardness, quality score, and
                        amplification.</b></p>
                <p class="mb-16"> N.O.V.A uses high-grade standardized extracts and
                    ingredients that tap into multiple testosterone-boosting
                    pathways to <b class="text-red-700">massively enhance free and total testosterone
                        levels.</b></p>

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
                <p class="mb-5">We spared no expense when creating Penaril.<br> <b class="text-red-700">A $465
                        million investment was made in supplement ingredient
                        research.</b></p>
                <p class="mb-16">This is the most <span class="text-red-700 font-bold">EXCLUSIVE</span> and <span class="text-red-700 font-bold">ADVANCED</span> penis enhancement
                    pill ever created. By not having a financial limit when
                    creating Penaril, the research team and scientists were able
                    to produce the most effective <span class="text-red-700 font-bold">penis enlargement pill in the
                        history of mankind.</span></p>

                <div @click="document.getElementById('q_spacer').remove(); scrollToSection('target-q9'); "
                     class="max-w-[386px] mx-auto cursor-pointer text-center border rounded-full py-2.5 bg-black text-white mt-5">
                    NEXT
                </div>
            </div>
            <div class="h-[30vh] hidden" id="q_spacer"></div>

        </div>
    </div>


    <div id="target-q9" class="hidden wow fadeInUp"
         data-wow-duration="2s">
        <div class="text-center mt-32 mb-16">
            <div class=" text-xl md:text-2xl font-bold">Why Did We Create the Most Superior <br>
                Penis Enlargement Pill Ever? </div><br><br>

            <div class=" text-xl md:text-2xl font-bold">Because…</div>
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
                    <div class="grid grid-cols-7 text-white pr-4 py-11 gap-2 place-items-center ">
                        <div class="col-span-3 text-center">
                            <div data-count="91"
                                 x-data="countUp"
                                 x-init="init"
                                 class="text-white text-[100px] font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 ">of women fantasize about men who
                            have massive penises.
                        </div>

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
                    <div class="text-white pr-4 py-11  gap-2 place-items-center grid grid-cols-7">
                        <div class="col-span-3 text-center">
                            <div data-count="83"
                                 x-data="countUp"
                                 x-init="init"
                                 class="text-white text-[100px] font-steelfish italic">

                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 ">of women would cheat if it meant
                            having the best sex of their lives.
                        </div>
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
                    <div class="text-white pr-4 py-11  gap-3 place-items-center  grid grid-cols-7">
                        <div class="col-span-3 text-center">
                            <div data-count="94"
                                 x-data="countUp"
                                 x-init="init"
                                 class=" text-white text-[100px] font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 ">of women talk to their girlfriends about their partners’
                            penis size.</div>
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
                    <div class="text-white pr-4 py-11  gap-2 place-items-center  grid grid-cols-7">
                        <div class="col-span-3 text-center">
                            <div data-count="96"
                                 x-data="countUp"
                                 x-init="init"
                                 class="text-white text-[100px] font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 ">
                            of women have dildos that are bigger than their
                            boyfriend’s penis.
                        </div>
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
                    <div class="text-white pr-2 py-11  gap-4 place-items-center  grid grid-cols-7">
                        <div class="col-span-3 text-center">
                            <div data-count="100"
                                 x-data="countUp"
                                 x-init="init"
                                 class="text-white text-[100px] font-steelfish italic">
                                <span x-text="value + '%'"></span>
                            </div>
                        </div>
                        <div class="col-span-4 ">
                            of women would have stronger, wilder orgasms if their
                            partner has a massive penis.
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="container md:text-[20px] max-w-[900px]">
            <hr>
            <br>
            <br>
            <div>
                <h2 class="text-center text-[22px] md:text-[26px] my-10 md:my-20 font-bold">
                    Penaril is the Ultimate in Men's Luxury Supplementation
                </h2>
                <div class="tracking-[-0.3px]">
                    <p class="mb-8">The only scientifically validated, high-potency formula crafted for the sophisticated man who accepts only the finest in life.</p>

                    <p class="mb-8">Penaril stands alone as the most advanced supplement in male vitality, <b class="text-red-700">meticulously designed to elevate erection size, sexual performance, libido, and sex drive.</b></p>
                </div>

            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">

            <div class="tracking-[-0.3px]">
                <p class="mb-8">Each ingredient in Penaril is sourced from the purest, most elite origins and enhanced for maximum bioavailability, delivering <b class="text-red-700">unparalleled benefits</b> at a cellular level to transform your sexual health.</p>

                <p class="mb-8">Penaril’s proprietary blend works synergistically to promote <b class="text-red-700">superior blood flow</b>, fueling natural erection size enhancement and ensuring sustained sexual performance and libido.</p>
            </div>

            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">
            <div class="tracking-[-0.3px]">
                <p class="mb-8">The formula’s powerful botanicals and adaptogens are <b class="text-red-700">clinically validated to vastly increase libido and sharpen sexual desire</b>, giving you an edge in every sexual encounter.</p>

                <p class="mb-8">Additionally, Penaril supports balanced testosterone levels, leading to a consistent drive and a more vibrant experience, <b class="text-red-700">backed by the most rigorous standards of scientific validation.</b></p>
            </div>
            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto w-[86px]" loading="lazy">
            <div class="tracking-[-0.3px]">

                <p class="mb-8">Designed for the affluent man who values discretion and exclusivity, <b class="text-red-700">Penaril’s benefits</b> go beyond mere sexual performance; it redefines sexual vitality.
                </p>
                <p class="mb-8">The supplement is elegantly packaged and crafted to match your refined sex life, providing not just a massive penis but a <b class="text-red-700">high-end experience</b> for <b class="text-red-700">ultimate sexual gratification.</b></p>

                <p class="mb-8">With Penaril, you know that your <b class="text-red-700">sexual health is optimized to the fullest potential</b> for maximized erection size and quality.</p>

            </div>
            <img src="/images/penaril/ICON.svg" alt="" class="my-20 mx-auto  w-[86px]" loading="lazy">

            <div class="tracking-[-0.3px]">
                <p class="mb-8"> Elevate your expectations with Penaril—the ultimate fusion of precision, science, and luxury, designed to help you embody sexual power, men’s virility, and <b class="text-red-700">unshakable confidence with BIGGEST erections you’ll ever have.</b></p>
            </div>

            <div class="text-center my-24 md:my-48">
                <h2 class="mt-20 mb-10 md:my-20 text-xl md:text-3xl font-bold">
                    Are you ready to live life with a <br class="md:hidden"><span class="text-red-700">BIGGER</span> penis?
                </h2>

                <a href="/penaril/premium" class="block md:inline-block bg-black text-white rounded-full py-3 px-10 md:px-32">Start My Journey Now</a>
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

