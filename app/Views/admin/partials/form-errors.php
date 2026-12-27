<?php
$errors = $errors ?? [];
$formError = (string) ($errors['_form'] ?? '');
$fieldErrors = $errors;
unset($fieldErrors['_form']);
?>
<?php if ($formError !== ''): ?>
    <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-base font-medium text-red-950" role="alert">
        <?= e($formError) ?>
    </div>
<?php endif; ?>
<?php if ($fieldErrors !== []): ?>
    <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-base text-red-950" role="alert">
        <p class="font-semibold">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 text-sm">
            <?php foreach ($fieldErrors as $message): ?>
                <li><?= e((string) $message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
