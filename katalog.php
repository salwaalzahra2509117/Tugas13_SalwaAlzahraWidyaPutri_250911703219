
<?php
require_once "service/auth.php";
wajib_login();

include "service/database.php";

$judul_halaman = "Katalog Koleksi";
$tampil_cari = true;

// 1. Mengambil koleksi langsung dari database
$sql = "SELECT
            koleksi_museum.id_koleksi,
            koleksi_museum.nomor_inventaris,
            koleksi_museum.judul_koleksi,
            koleksi_museum.tahun_perolehan,
            koleksi_museum.gambar,
            koleksi_museum.deskripsi,
            kategori_museum.nama_kategori
        FROM koleksi_museum
        JOIN kategori_museum
            ON koleksi_museum.id_kategori = kategori_museum.id_kategori
        ORDER BY koleksi_museum.id_koleksi DESC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Gagal mengambil data koleksi: " . mysqli_error($koneksi));
}

include "layout/header.php";
?>

<section>
    <h2>Katalog Koleksi Museum</h2>

    <p>
        Berikut merupakan koleksi benda bersejarah yang terdapat
        dalam Museum Digital Perpustakaan UM.
    </p>

    <p id="jumlah"></p>

    <p id="kosong" hidden>
        Koleksi tidak ditemukan.
    </p>
</section>

<section>
    <div class="collection-list">

        <?php while ($k = mysqli_fetch_assoc($hasil)) { ?>

            <article class="collection-card"
                data-kategori="<?= htmlspecialchars($k["nama_kategori"], ENT_QUOTES, "UTF-8") ?>">

                <h3>
                    <?= htmlspecialchars($k["judul_koleksi"]) ?>
                </h3>

                <?php if (!empty($k["gambar"])) { ?>

                    <img
                        src="gambar_koleksi/<?= rawurlencode($k["gambar"]) ?>"
                        alt="<?= htmlspecialchars($k["judul_koleksi"]) ?>">

                <?php } else { ?>

                    <p>Foto koleksi belum tersedia.</p>

                <?php } ?>

                <p>
                    <?= htmlspecialchars($k["deskripsi"] ?? "Deskripsi belum tersedia.") ?>
                </p>

                <a href="detail.php?id=<?= (int) $k["id_koleksi"] ?>"
                   class="btn">
                    Lihat Detail
                </a>

            </article>

        <?php } ?>

    </div>
</section>

<script>
    // 2. Mengambil elemen pencarian dan filter
    const kolomCari = document.getElementById("cari");
    const pilihKategori = document.getElementById("kategori");
    const semuaKartu = document.querySelectorAll(".collection-card");
    const teksJumlah = document.getElementById("jumlah");
    const teksKosong = document.getElementById("kosong");

    // 3. Fungsi pencarian dan filter
    function saringKoleksi() {

        const kataKunci = kolomCari.value.toLowerCase().trim();
        const kategoriDipilih = pilihKategori.value;

        let jumlah = 0;

        semuaKartu.forEach(function (kartu) {

            const judul = kartu.querySelector("h3").textContent.toLowerCase();

            const cocokKategori =
                kategoriDipilih === "semua" ||
                kartu.dataset.kategori === kategoriDipilih;

            const cocokKata = judul.includes(kataKunci);

            if (cocokKategori && cocokKata) {

                kartu.style.display = "";
                jumlah++;

            } else {

                kartu.style.display = "none";

            }

        });

        teksJumlah.textContent = jumlah + " koleksi ditemukan";
        teksKosong.hidden = jumlah !== 0;
    }

    // 4. Menjalankan pencarian dan filter
    kolomCari.addEventListener("input", saringKoleksi);
    pilihKategori.addEventListener("change", saringKoleksi);

    saringKoleksi();
</script>

<?php include "layout/footer.php"; ?>
