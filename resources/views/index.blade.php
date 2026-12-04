
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website Sekolah</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f4f4;
    padding: 30px;
}

.container {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

.page {
    width: 280px;
    min-height: 450px;
    background: white;
    border: 2px solid #18aee0;
    position: relative;
    box-shadow: 0 2px 5px #ccc;
}

nav {
    height: 35px;
    background: turquoise;
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 5px;
}

nav button {
    border: none;
    background: transparent;
    font-size: 10px;
    cursor: pointer;
    color: #222;
}

nav button:hover {
    color: white;
}

.content {
    padding: 15px;
    font-size: 11px;
    line-height: 1.5;
}

.logo {
    width: 25px;
    height: 25px;
    margin-bottom: 10px;
}

h3 {
    font-size: 15px;
    margin-bottom: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: turquoise;
    font-size: 10px;
}

th, td {
    border: 1px solid #fff;
    padding: 8px 4px;
    text-align: center;
}

th {
    background: #20c9c0;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.profile img {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    object-fit: cover;
}

.footer {
    position: absolute;
    bottom: 0;
    height: 30px;
    width: 100%;
    background: #d8d8d8;
}

/* Halaman aktif */
.page-content {
    display: none;
}

.page-content.active {
    display: block;
}
</style>
</head>

<body>

<div class="container">

    <!-- DASHBOARD -->
    <div class="page">
        <nav>
            <button onclick="showPage(0)">Dashboard</button>
            <button onclick="showPage(1)">Data Guru</button>
            <button onclick="showPage(2)">About</button>
        </nav>

        <div class="content page-content active">
            <h3>🏫 Dashboard</h3>
            <h4>Selamat Datang di Website Sekolah</h4>
            <br>
            <p>
                Website sekolah merupakan media informasi
                yang digunakan untuk memberikan informasi
                mengenai kegiatan dan data sekolah.
            </p>
            <br>
            <b>Tujuan Website:</b>
            <ul style="padding-left:15px;">
                <li>Memberikan informasi sekolah.</li>
                <li>Menampilkan data guru.</li>
                <li>Memudahkan akses informasi.</li>
                <li>Memperkenalkan profil sekolah.</li>
            </ul>
        </div>

        <div class="footer"></div>
    </div>

    <!-- DATA GURU -->
    <div class="page">
        <nav>
            <button onclick="showPage(0)">Dashboard</button>
            <button onclick="showPage(1)">Data Guru</button>
            <button onclick="showPage(2)">About</button>
        </nav>

        <div class="content page-content">
            <h3>Data Guru</h3>

            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Ibu Siti</td>
                    <td>Matematika</td>
                    <td>VII-A</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Pak Agus</td>
                    <td>IPA</td>
                    <td>VIII-B</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Ibu Tini</td>
                    <td>IPS</td>
                    <td>VIII-A</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Pak Wildan</td>
                    <td>Bahasa</td>
                    <td>VII-C</td>
                </tr>
            </table>
        </div>

        <div class="footer"></div>
    </div>

    <!-- ABOUT -->
    <div class="page">
        <nav>
            <button onclick="showPage(0)">Dashboard</button>
            <button onclick="showPage(1)">Data Guru</button>
            <button onclick="showPage(2)">About</button>
        </nav>

        <div class="content page-content">
            <div class="profile">
                <div>
                    <h3>Halo, Reyhan Maulana Al Farizi</h3>
                    <b>XI PPLG 4</b>
                </div>

                <img src="https://i.pravatar.cc/150?img=12"
                     alt="Foto Profil">
            </div>

            <p>
                Halo! Saya adalah seorang pelajar jurusan PPLG.
                Website ini dibuat sebagai bagian dari tugas
                pembelajaran sekaligus untuk mengembangkan
                kreativitas dan kemampuan saya dalam bidang
                pemrograman.
            </p>
        </div>

        <div class="footer"></div>
    </div>

</div>

<script>
function showPage(index) {
    let pages = document.querySelectorAll(".page");

    pages.forEach(page => {
        let contents = page.querySelector(".page-content");
        contents.classList.remove("active");
    });

    pages[index].querySelector(".page-content")
        .classList.add("active");
}
</script>

</body>
</html>
