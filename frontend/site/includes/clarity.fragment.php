<?php
// Microsoft Clarity analytics
// This fragment outputs the inline script content without <script> tags
// The calling code wraps it with <script nonce="..."> for CSP compliance
?>
window.addEventListener("load", function () {
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "z7bx9glj1g");
}, { once: true });