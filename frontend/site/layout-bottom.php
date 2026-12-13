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
<?php readfile(__DIR__ . '/includes/contact-cta.fragment.html'); ?>
<script src="/assets/vendor/jquery.min.js?ver=3.7.1" defer integrity="sha384-vT0xsrWPQ3JMjk9+X3p3J4glfdqQsMBzYwpxS1LPybrkJs6kZDw7slFXJ2iUkUy4" crossorigin></script>
<script src="/assets/bundles/ds-bundle-js-409edc9553bebdaf.js?ver=20261021i" defer integrity="sha384-dcRj92s9NqfLOdOughZIx2Ibw/hnBHxdSo2iX8z5Rg5gfDwunzxZQFJSlmkyf6nV" crossorigin></script>
<script src="/assets/js/api.js" defer integrity="sha384-auzOi5V9OtwXDi88Cl9srEV1I6tc60dtCOh4c4A/3JjnTXnNwj66cA2MiBhoJkB7" crossorigin></script>
<script src="/assets/js/site.js" defer integrity="sha384-CcfucenK98Yecyvws8ivZ0V1PFgD+ClyJ+qaz0PUmxJUXOjA77f6/JiPZjkahg3F" crossorigin></script>
<?php
$nonce = $GLOBALS['csp_nonce'] ?? '';
if ($nonce) {
    echo '<script nonce="' . htmlspecialchars($nonce, ENT_QUOTES) . '">'; 
    readfile(__DIR__ . '/includes/clarity.fragment.php');
    echo '</script>';
} else {
    readfile(__DIR__ . '/includes/clarity.fragment.html');
}
?>
</body>
</html>
