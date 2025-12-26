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
            'class' => 'block w-full px-3 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
        'errorOptions' => ['class' => 'text-sm text-red-600 mt-1',],],]); ?>

<input type="hidden" name="nextq" value="<?=$nextq??''?>">
<input type="hidden" name="prevq" value="<?=$prevq??''?>">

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
    ->hiddenInput(['value' => '/penaril/premium'])
    ->label(FALSE) ?>

<div class="grid md:grid-cols-2 gap-y-5 gap-x-10 pb-[60px]">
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
                ['inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']])
                ->dropDownList($model->getCountries(),
                    ['onchange' => 'getState(this.value, "[name=\'LeadGenForm[shippingState]\']")']); ?>
        </div>
        <div class="col-span-1">
            <?= $form->field($model,
                'shippingState',[
                    'inputOptions' => ['class' => 'col-start-1 row-start-1 appearance-auto cursor-pointer block w-full px-1 md:px-5 bg-white py-1.5 tracking-tight
                            focus:border-indigo-500 focus:ring-indigo-500 text-base'],
                    'options'      => ['class' => 'grid']
                ])
                ->dropDownList($model->getStates(),
                    ['prompt' => 'State']); ?>
        </div>
    </div>

</div>
<div x-data="orderForm">
    <div id="q10_question1" class="bg-[#030303] block text-center py-2.5 max-w-[410px] w-full mx-auto text-white text-sm rounded-full tracking-tight cursor-pointer"
            @click="submitForm">Continue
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
                                const prevq = document.querySelector(`.${data.prevq}`);
                                const nextq = document.querySelector(`.${data.nextq}`);

                                if (prevq) prevq.style.display = 'none';
                                if (nextq) nextq.style.display = 'block';
                            })

                    } else {
                        console.log("Validation errors detected.");
                    }
                }, 100);
            }
        }));
    });
</script>
