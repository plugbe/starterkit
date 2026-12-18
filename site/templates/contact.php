<?php snippet('header') ?>
<section class="contact">
    <div class="contact-inner">
        <div class="contact-intro">
            <h1 class="contact-title text-2xl font-medium"><?= $page->title()->esc() ?></h1>
            <?php if ($page->body1()->isNotEmpty()): ?>
            <div class="contact-body text-base"><?= $page->body1()->kt() ?></div>
            <?php endif ?>
        </div>

        <div class="contact-form">
            <?= snippet('forms/form-contact') ?>
        </div>
    </div>
</section>
<?php snippet('footer') ?>
