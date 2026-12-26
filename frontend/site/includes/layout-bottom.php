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
<script src="/assets/vendor/jquery.min.js?ver=3.7.1" defer integrity="sha384-vT0xsrWPQ3JMjk9+X3p3J4glfdqQsMBzYwpxS1LPybrkJs6kZDw7slFXJ2iUkUy4" crossorigin="anonymous"></script>
<script src="/assets/bundles/ds-bundle-js-409edc9553bebdaf.js?ver=20261021i" defer integrity="sha384-dcRj92s9NqfLOdOughZIx2Ibw/hnBHxdSo2iX8z5Rg5gfDwunzxZQFJSlmkyf6nV" crossorigin="anonymous"></script>
<script src="/assets/js/api.js" defer integrity="sha384-auzOi5V9OtwXDi88Cl9srEV1I6tc60dtCOh4c4A/3JjnTXnNwj66cA2MiBhoJkB7" crossorigin="anonymous"></script>
<script src="/assets/js/site.js" defer integrity="sha384-CcfucenK98Yecyvws8ivZ0V1PFgD+ClyJ+qaz0PUmxJUXOjA77f6/JiPZjkahg3F" crossorigin="anonymous"></script>
<script src="/assets/js/ana-embed-players.js?ver=20261110" defer integrity="sha384-TV/SuQ4RZOEkT4d2iDI/mTV5o/96HTUKMnxlvUdv3AuphAgqhj9vRrxSguJl+3/n" crossorigin="anonymous"></script>
<script nonce="<?= $GLOBALS['csp_nonce'] ?? '' ?>">
<?php readfile(__DIR__ . '/clarity.fragment.php'); ?>
</script>
</body>
</html>
