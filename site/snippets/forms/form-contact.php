<?php $form = plugForm('contact') ?>
<form <?= $form->attr() ?>>
    <?php if ($form->succeeded()): ?>
    <p class="form-status" data-form-status role="status"><?= esc($form->message()) ?></p>
    <?php else: ?>
    <div class="form-grid">
        <div class="form-group group-voornaam">
            <input name="voornaam" type="text" autocomplete="given-name" maxlength="100" placeholder="<?= t('voornaam') ?>" aria-label="<?= t('voornaam') ?>" value="<?= $form->old('voornaam') ?>" required <?= $form->aria('voornaam') ?>>
            <p class="error-text" id="<?= $form->errorId('voornaam') ?>" data-error-for="voornaam"><?= esc($form->error('voornaam') ?? '') ?></p>
        </div>

        <div class="form-group group-naam">
            <input name="naam" type="text" autocomplete="family-name" maxlength="100" placeholder="<?= t('naam') ?>" aria-label="<?= t('naam') ?>" value="<?= $form->old('naam') ?>" required <?= $form->aria('naam') ?>>
            <p class="error-text" id="<?= $form->errorId('naam') ?>" data-error-for="naam"><?= esc($form->error('naam') ?? '') ?></p>
        </div>

        <div class="form-group group-email w-full">
            <input name="email" type="email" autocomplete="email" placeholder="<?= t('e-mailadres') ?>" aria-label="<?= t('e-mailadres') ?>" value="<?= $form->old('email') ?>" required <?= $form->aria('email') ?>>
            <p class="error-text" id="<?= $form->errorId('email') ?>" data-error-for="email"><?= esc($form->error('email') ?? '') ?></p>
        </div>

        <div class="form-group group-message w-full">
            <textarea name="message" rows="6" maxlength="5000" placeholder="<?= t('boodschap') ?>" aria-label="<?= t('boodschap') ?>" required <?= $form->aria('message') ?>><?= $form->old('message') ?></textarea>
            <p class="error-text" id="<?= $form->errorId('message') ?>" data-error-for="message"><?= esc($form->error('message') ?? '') ?></p>
        </div>
    </div>

    <?= $form->hidden() ?>

    <div class="form-group noline policy group-policy">
        <input type="checkbox" id="policy" name="policy" required <?= $form->checked('policy') ? 'checked' : '' ?> <?= $form->aria('policy') ?>>
        <label class="checkbox" for="policy"><?= t('ik-aanvaard-de') ?> <a href="<?= page('legal/privacy-policy')?->url() ?>" target="_blank"><?= page('legal/privacy-policy')?->title()->esc() ?></a></label>
        <p class="error-text error-policy" id="<?= $form->errorId('policy') ?>" data-error-for="policy"><?= esc($form->error('policy') ?? '') ?></p>
    </div>

    <button type="submit" class="btn border-red font-medium text-base text-red"><?= t('versturen') ?></button>

    <p class="form-status" data-form-status role="status" <?= $form->failed() ? 'data-type="error"' : '' ?>><?= esc($form->message() ?? '') ?></p>
    <?php endif ?>
</form>
