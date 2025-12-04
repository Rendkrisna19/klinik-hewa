@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
<style>
body {
    background-color: #f8fbff;
    font-family: 'Poppins', sans-serif;
}

.header-artikel {
    background: linear-gradient(to right, #0077b6, #00b4d8);
    color: white;
    text-align: center;
    padding: 80px 20px 60px;
    border-bottom-left-radius: 60px;
    border-bottom-right-radius: 60px;
}
.header-artikel h1 {
    font-weight: 700;
    font-size: 42px;
}

.card-artikel {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    transition: transform 0.3s;
    background-color: #ffffff;
}
.card-artikel:hover {
    transform: translateY(-5px);
}
.card-artikel img {
    height: 250px;
    object-fit: cover;
}
.card-body h5 {
    color: #0077b6;
    font-weight: 700;
    font-size: 18px;
}
.card-body p {
    color: #555;
    font-size: 14px;
}
.read-more {
    color: #0077b6;
    font-weight: 600;
    text-decoration: none;
}
.read-more:hover {
    text-decoration: underline;
}
.article-date {
    font-size: 13px;
    color: #777;
}

/* Modal */
.modal-content {
    border-radius: 20px;
    border: none;
}
.modal-header {
    background: linear-gradient(to right, #0077b6, #00b4d8);
    color: white;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
}
.modal-body img {
    border-radius: 15px;
    margin-bottom: 20px;
    width: 100%;
    object-fit: cover;
}
</style>


{{-- Header --}}
<div class="header-artikel">
    <h1>Artikel Klinik Hewan</h1>
</div>

{{-- List Artikel --}}
<div class="container my-5">
    <div class="row g-4">

        {{-- Artikel 1 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster1.jpg') }}" class="card-img-top" alt="poster1">
                <div class="card-body">
                    <h5>Cara Mengenali Tanda-Tanda Anjing Sedang Sakit</h5>
                    <p>Anjing yang sedang sakit biasanya menunjukkan perubahan perilaku....</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel1">READ MORE →</a>
                </div>
            </div>
        </div>

        {{-- Artikel 2 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster2.jpg') }}" class="card-img-top" alt="poster2">
                <div class="card-body">
                    <h5>Tips Menjaga Bulu Kelinci Tetap Halus dan Bersih</h5>
                    <p>Bulu kelinci yang sehat dan berkilau adalah tanda perawatan yang baik...</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel2">READ MORE →</a>
                </div>
            </div>
        </div>

        {{-- Artikel 3 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster3.jpg') }}" class="card-img-top" alt="poster3">
                <div class="card-body">
                    <h5>Kucingmu Tiba-Tiba Galak? Waspadai Tanda Stres Ini!</h5>
                    <p>Lingkungan yang bising atau perubahan rutinitas dapat memicu stres pada kucing</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel3">READ MORE →</a>
                </div>
            </div>
        </div>

        {{-- Artikel 4 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster4.jpg') }}" class="card-img-top" alt="poster4">
                <div class="card-body">
                    <h5>Burung Peliharaan Gampang Stres? Ini Solusi Sederhana yang Ampuh</h5>
                    <p>Tips Agar Burung Peliharaan Tidak Stress</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel4">READ MORE →</a>
                </div>
            </div>
        </div>

        {{-- Artikel 5 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster5.jpg') }}" class="card-img-top" alt="poster5">
                <div class="card-body">
                    <h5>5 Cara Bikin Hewan Peliharaan Lebih Bahagia di Rumah</h5>
                    <p>Agar Hewan Peliharaanmu Bahagia dan Terawat</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel5">READ MORE →</a>
                </div>
            </div>
        </div>

        {{-- Artikel 6 --}}
        <div class="col-md-4">
            <div class="card card-artikel h-100">
                <img src="{{ asset('images/poster6.jpg') }}" class="card-img-top" alt="poster6">
                <div class="card-body">
                    <h5>Kucingmu Sering Tidur Sepanjang Hari? Ini Arti di Baliknya!</h5>
                    <p>Arti Di Balik Kucing Tidur Sepanjang Hari</p>
                    <a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#artikel6">READ MORE →</a>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ====== MODAL ARTIKEL ====== --}}

{{-- Modal Artikel 1 --}}
<div class="modal fade" id="artikel1" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Kenali Tanda Kucing Mengalami Dehidrasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster1.jpg') }}">
                <p>Anjing yang sakit biasanya tampak lemas, kehilangan nafsu makan, atau lebih sering tidur dari biasanya. Kadang mereka juga muntah, diare, atau bersembunyi karena merasa tidak nyaman. Perubahan perilaku kecil seperti tidak mau diajak main pun bisa jadi tanda awal. Jika gejala berlangsung lebih dari satu hari, segera bawa ke dokter hewan agar bisa ditangani lebih cepat.</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Artikel 2 --}}
<div class="modal fade" id="artikel2" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Tips Merawat Bulu Kelinci Agar Tetap Lembut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster2.jpg') }}">
                <p>Bulu kelinci yang lembut menandakan kondisi tubuh yang sehat dan terawat. Sikat bulu kelinci secara rutin untuk menghindari kusut dan rontok berlebihan. Gunakan sisir lembut dan hindari memandikan kelinci terlalu sering agar minyak alami kulit tetap terjaga. Pastikan juga kandang dan lingkungannya selalu bersih agar bulunya tidak mudah kotor.</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Artikel 3 --}}
<div class="modal fade" id="artikel3" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Cara Menenangkan Kucing Stress</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster3.jpg') }}">
                <p>Kucing yang stres sering menunjukkan perilaku tak biasa seperti mendesis, menghindar, atau bahkan menggigit. Perubahan lingkungan, suara keras, atau kehadiran hewan baru bisa menjadi pemicunya. Berikan ruang aman dan waktu untuk menyesuaikan diri. Sedikit perhatian dan kasih sayang bisa membantu menenangkan hatinya.</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Artikel 4 --}}
<div class="modal fade" id="artikel4" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Agar Burung Peliharaan Tidak Stress</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster4.jpg') }}">
                <p>Burung bisa stres jika lingkungan terlalu bising atau kandangnya jarang dibersihkan. Stres dapat membuat bulu rontok dan kicauan berkurang. Tempatkan kandang di area tenang dengan pencahayaan alami. Tambahkan mainan kecil atau cermin agar burung lebih terhibur dan aktif kembali.</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Artikel 5 --}}
<div class="modal fade" id="artikel5" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Agar Hewan Peliharaanmu Bahagia dan Terawat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster5.jpg') }}">
                <p>Kebahagiaan hewan peliharaan bukan cuma dari makanan, tapi juga dari perhatian dan rutinitas yang sehat. Luangkan waktu untuk bermain, ajak jalan-jalan, dan beri pujian kecil. Hewan yang bahagia akan lebih aktif dan punya nafsu makan yang baik. Dengan cinta dan konsistensi, mereka akan tumbuh jadi sahabat paling setia.</p>
            </div>
        </div>
    </div>
</div>

{{-- Modal Artikel 6 --}}
<div class="modal fade" id="artikel6" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Arti Di Balik Kucing Tidur Sepanjang Hari</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/poster6.jpg') }}">
                <p>Kucing memang dikenal suka tidur, tapi jam tidur yang berlebihan bisa menandakan sesuatu. Mungkin ia bosan, kurang stimulasi, atau sedang tidak enak badan. Coba berikan mainan interaktif dan ajak bermain ringan untuk menstimulasi aktivitasnya. Dengan perhatian kecil, kamu bisa menjaga kucing tetap aktif dan sehat.</p>
            </div>
        </div>
    </div>
</div>

@endsection