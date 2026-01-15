<?php
// Footer sederhana tanpa galeri
?>
<footer style="background: #f5f5f5; border-top: 3px solid #008000; margin-top: 80px; padding: 60px 0 40px 0; color: #666; width: 100%;">
    <div class="container">
        <div class="row">
            <!-- Informasi Masjid -->
            <div class="col-md-4 col-sm-6" style="padding-bottom: 30px;">
                <h4 style="color: #008000; margin-bottom: 15px; font-weight: bold;">📍 Masjid Kami</h4>
                <p style="line-height: 1.8;">
                    <strong>KKM 14 Abhinaya Seva</strong><br>
                    UIN Maulana Malik Ibrahim<br>
                    Malang, Indonesia<br><br>
                    <a href="tel:+62341551354" style="color: #008000; text-decoration: none; display: inline-block;">📞 (0341) 551-354</a>
                </p>
            </div>

            <!-- Menu Cepat -->
            <div class="col-md-4 col-sm-6" style="padding-bottom: 30px;">
                <h4 style="color: #008000; margin-bottom: 15px; font-weight: bold;">🔗 Menu Utama</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>" style="color: #008000; text-decoration: none;">🏠 Beranda</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>struktur-pengurus.php" style="color: #008000; text-decoration: none;">👥 Struktur Pengurus</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>waktu-sholat.php" style="color: #008000; text-decoration: none;">⏰ Jadwal Sholat</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>about.php" style="color: #008000; text-decoration: none;">ℹ️ Tentang Kami</a></li>
                    <li><a href="<?php echo $base_url; ?>contact.php" style="color: #008000; text-decoration: none;">✉️ Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Fitur Masjid -->
            <div class="col-md-4 col-sm-12" style="padding-bottom: 30px;">
                <h4 style="color: #008000; margin-bottom: 15px; font-weight: bold;">🕌 Fitur Masjid</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>keuangan-masjid.php" style="color: #008000; text-decoration: none;">💰 Keuangan</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>open-donasi.php" style="color: #008000; text-decoration: none;">🎁 Donasi</a></li>
                    <li style="margin-bottom: 10px;"><a href="<?php echo $base_url; ?>family-corner.php" style="color: #008000; text-decoration: none;">👨‍👩‍👧‍👦 Family Corner</a></li>
                    <li><a href="<?php echo $base_url; ?>progres-pembangunan.php" style="color: #008000; text-decoration: none;">🏗️ Progres Pembangunan</a></li>
                </ul>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #ddd; margin: 40px 0 30px 0;">

        <!-- Copyright -->
        <div style="text-align: center; padding: 20px 0 0 0; color: #999; font-size: 13px; border-top: 1px solid #ddd;">
            <p style="margin: 0 0 10px 0;">&copy; <?php echo date('Y'); ?> KKM 14 Abhinaya Seva UIN Maulana Malik Ibrahim Malang</p>
            <p style="margin: 0; font-size: 12px;">All rights reserved. | Developed with ❤️ for the community</p>
        </div>
    </div>
</footer>


<script src="<?php echo $base_url; ?>assets/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo $base_url; ?>assets/ticker/jquery.ticker.min.js"></script>
<script src="<?php echo $base_url; ?>assets/wow/dist/wow.min.js"></script>
<script src="<?php echo $base_url; ?>dist/js/portalberita.js"></script>
</body>
</html>