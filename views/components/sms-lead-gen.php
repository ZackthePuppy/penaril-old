<?php

use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->registerJsFile(Url::to(['/js/order.js']),
    ['depends' => 'yii\web\JqueryAsset']);

?>
<?php $form = ActiveForm::begin([

    'id'                   => 'make-lead-gen',
    'enableAjaxValidation' => TRUE,
    'validationUrl'        => ['/order/lead-gen'],

    'options'     => [// e.g., a Tailwind utility class for spacing or background color
        'class' => ''],
    'fieldConfig' => [
        'template'     => "{label}\n{input}\n{error}",
        'labelOptions' => ['class' => 'hidden',],
        'inputOptions' => [
            'class' => 'block w-full px-3 md:px-5 bg-white py-2 tracking-tight border border-[#D2D4D7] rounded-md
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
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
<?= $form->field($model,
    'page')
    ->hiddenInput(['value' => '/supps/lead-capture'])
    ->label(FALSE) ?>


<div class="grid md:grid-cols-2 gap-y-5 gap-x-10 pb-[20px]">
    <div class="col-span-1">
        <?= $form->field($model,
            'firstName',
            ['inputOptions' => ['placeholder' => 'First Name'],
                'options'      => ['class' => '']]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'lastName',
            ['inputOptions' => ['placeholder' => 'Last Name'],
                'options'      => ['class' => '']]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'email',
            ['inputOptions' => ['placeholder' => 'Email Address'],
                'options'      => ['class' => '']])
            ->textInput()
            ->input('email',
                ['maxlength' => TRUE]) ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'phone',
            ['inputOptions' => ['placeholder' => 'Phone'],
                'options'      => ['class' => '']])
            ->textInput()
            ->input('tel',
                ['maxlength' => TRUE]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingAddress1',
            ['inputOptions' => ['placeholder' => 'Address'],
                'options'      => ['class' => '']]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingCity',
            ['inputOptions' => ['placeholder' => 'City'],
                'options'      => ['class' => '']]); ?>
    </div>
    <div class="col-span-1">
        <?= $form->field($model,
            'shippingZip',
            ['inputOptions' => ['placeholder' => 'Zip'],
                'options'      => ['class' => '']])
            ->input('tel'); ?>
    </div>
    <div class="col-span-1 grid grid-cols-2 gap-x-5">
        <div class="col-span-1">
            <?= $form->field($model,
                'shippingCountry',
                ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 tracking-tight border border-[#D2D4D7] rounded-md
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']])
                ->dropDownList($model->getCountries(),
                    ['onchange' => 'getState(this.value, "[name=\'LeadGenForm[shippingState]\']")']); ?>
        </div>
        <div class="col-span-1">
            <?= $form->field($model,
                'shippingState',[
                    'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-3 bg-white py-2 tracking-tight border border-[#D2D4D7] rounded-md
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']
                ])
                ->dropDownList($model->getStates(),
                    ['prompt' => 'State']); ?>
        </div>
    </div>

</div>
<div x-data="orderForm">
    <div class="bg-[#0FBE00] block text-white text-center py-5 tracking-tight text-xl font-bold text-uppercase rounded-full max-w-[392px] w-full mx-auto mt-5 cursor-pointer"
            @click="submitForm">Continue
    </div>
    <div id="success-modal" class="fixed inset-0 flex justify-center backdrop-blur-[1px] bg-white/30  pt-10 md:pt-30 hidden">
        <div class="bg-white rounded shadow-xl max-w-[360px] md:max-w-[500px] max-h-[240px] w-full">
            <div class="text-xl py-3 px-4 border-b border-gray-300">
                Please wait
            </div>
            <div class="px-4 py-10">
                <div class="flex justify-center">
                    <div class="w-10 h-10 border-4 border-gray-300 border-t-blue-500 rounded-full animate-spin"></div>
                </div>
                <div class="text-center pt-6">
                    Validating your info for eligbility...
                </div>
            </div>
        </div>
    </div>
</div>





<?php ActiveForm::end(); ?>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderForm', () => ({
            submitForm(event) {
                event?.preventDefault(); // Prevent default form submission

                const form = document.getElementById('make-lead-gen');

                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.dispatchEvent(new Event('blur'));
                });
                // ✅ Yii2 ActiveForm validation
                if (typeof yii !== 'undefined' && typeof yii.activeForm !== 'undefined') {
                    $(form).yiiActiveForm('validate');
                }

                // Wait for validation to complete
                setTimeout(() => {
                    const hasError = form.querySelectorAll('.has-error').length > 0;

                    if (!hasError) {
                        // No validation errors, proceed with submission
                        const formData = new FormData(form);

                        // Use Fetch API for AJAX submission
                        fetch('/order/lead-gen', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())

                            .then(data => {
                                document.getElementById('success-modal').classList.remove('hidden');

                                let i = 1;

                                function analyzeFunction() {
                                    const analyze = document.querySelector(`.analyze` + i);
                                    if (analyze) analyze.style.display = 'flex';
                                    if (i === 4) {
                                        return false;
                                    }

                                    i++;

                                    setTimeout(analyzeFunction, 2000);
                                }

                                // Wait for 3 seconds and then redirect
                                setTimeout(() => {
                                    const prevq = document.querySelector(`.lead-gen`);
                                    const nextq = document.querySelector(`.validation-div`);

                                    if (prevq) prevq.style.display = 'none';
                                    if (nextq) nextq.style.display = 'block';
                                    analyzeFunction();

                                }, 3000);
                            })

                    } else {
                        console.log("Validation errors detected.");
                    }
                }, 200);
            }
        }));
    });
</script>
