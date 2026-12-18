<!-- Cookie Consent by TermsFeed https://www.TermsFeed.com -->
<script type="text/javascript" src="//www.termsfeed.com/public/cookie-consent/4.2.0/cookie-consent.js" charset="UTF-8"></script>
<script type="text/javascript" charset="UTF-8">
document.addEventListener('DOMContentLoaded', function () {
cookieconsent.run({"notice_banner_type":"simple","consent_type":"express","palette":"light","language":"<?= $kirby->language()->code(); ?>","page_load_consent_levels":["strictly-necessary"],"notice_banner_reject_button_hide":false,"preferences_center_close_button_hide":false,"page_refresh_confirmation_buttons":false,"website_privacy_policy_url":"<?= page('legal/privacy-policy')->url(); ?>"});
});
</script>

<!-- Unnamed script -->
<script type="text/plain" data-cookie-consent="tracking" cookie-consent="tracking" async src="https://www.googletagmanager.com/gtag/js?id=IDHIER"></script>
<script type="text/plain" data-cookie-consent="tracking" cookie-consent="tracking">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'IDHIER');
</script>
<!-- end of Unnamed script-->
<!-- End Cookie Consent by TermsFeed https://www.TermsFeed.com -->

<!-- JS ==================================================================== -->
<script src="<?= url('assets/js/plugins/cookies.min.js') ?>" type="text/javascript"></script>

<script src="<?= url('assets/js/plugins/fancybox.umd.js') ?>" type="text/javascript"></script>
<script src="<?= url('assets/js/plugins/swiper-bundle.min.js') ?>" type="text/javascript"></script>
<script src="<?= url('assets/js/plugins/gsap.min.js') ?>" type="text/javascript"></script>
<script src="<?= url('assets/js/plugins/ScrollTrigger.min.js') ?>" type="text/javascript"></script>
<script src="<?= url('assets/js/plugins/ScrollToPlugin.min.js') ?>" type="text/javascript"></script>

<script src="<?php echo url('assets/js/min/scripts.min.js?v=' . $site->timestamp()->value()); ?>" type="text/javascript"></script>
<!-- Formulieren (plug-forms) -->
<?= snippet('plug-forms/script') ?>
