</main>
<footer id="colophon" class="site-footer AnaDentalFooter">
<?php readfile(__DIR__ . '/footer.ana.html'); ?>
</footer>
<?php
$modalPath = __DIR__ . '/installment-modal.fragment.html';
if (is_file($modalPath)) {
    readfile($modalPath);
}
?>
<?php readfile(__DIR__ . '/contact-cta.fragment.html'); ?>
<script src="/assets/vendor/jquery.min.js?ver=3.7.1" defer integrity="sha384-placeholder6" crossorigin="anonymous"></script>
<script src="/assets/bundles/ds-bundle-js-409edc9553bebdaf.js?ver=20261021i" defer integrity="sha384-placeholder7" crossorigin="anonymous"></script>
<script src="/assets/js/api.js" defer integrity="sha384-placeholder8" crossorigin="anonymous"></script>
<script src="/assets/js/site.js" defer integrity="sha384-placeholder9" crossorigin="anonymous"></script>
<script src="/assets/js/ana-embed-players.js?ver=20261110" defer integrity="sha384-placeholder10" crossorigin="anonymous"></script>
<script nonce="<?= $GLOBALS['csp_nonce'] ?? '' ?>">
<?php readfile(__DIR__ . '/clarity.fragment.php'); ?>
</script>
</body>
</html>