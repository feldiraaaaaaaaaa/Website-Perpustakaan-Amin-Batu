<?php
/* =========================================================
   service/helper.php
   Fungsi bantu: mengamankan teks sebelum dicetak ke HTML
   (mencegah XSS)
   ========================================================= */
if (!function_exists("esc")) {
    function esc($teks)
    {
        return htmlspecialchars((string)$teks, ENT_QUOTES, "UTF-8");
    }
}
