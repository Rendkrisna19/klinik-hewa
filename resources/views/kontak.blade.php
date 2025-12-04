@extends('layouts.app')

@section('title', 'Hubungi Kami - Monsabel Pets Clinic')

@section('content')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: linear-gradient(to right, #a8dadc, #f1faee, #caf0f8);
    font-family: 'Poppins', sans-serif;
}

/* Card gaya glassmorphism */
.card-glass {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 25px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}
.card-glass:hover {
    transform: translateY(-5px);
}

/* Ikon dan teks */
.contact-info i {
    width: 40px;
    text-align: center;
}
.contact-info h5 {
    color: #0077b6;
}
a.text-dark:hover {
    color: #0077b6 !important;
}

/* Map section */
.map-container iframe {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
}

/* Header */
.contact-header {
    text-align: center;
    margin-bottom: 30px;
}
.contact-header h2 {
    font-weight: 700;
    color: #023e8a;
}
.contact-header p {
    color: #333;
}

.schedule-item {
    display: flex;
    justify-content: space-between;
    max-width: 250px;
}
.schedule-item span:first-child {
    font-weight: 500;
}

</style>

<div class="container mt-5 mb-5">
    <div class="contact-header">
        <h2><i class="fa-solid fa-paw"></i> Hubungi Monsabel Pets Clinic</h2>
        <p>Kami siap memberikan perawatan terbaik untuk hewan kesayangan Anda 🐾</p>
    </div>

    <div class="card card-glass p-5 mx-auto" style="max-width: 850px;">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="contact-info">

                    <div class="d-flex align-items-start mb-4">
                        <i class="fa-solid fa-phone fa-2x text-success me-3"></i>
                        <div>
                            <h5 class="fw-semibold mb-1">Nomor Telepon</h5>
                            <p class="mb-0">0813-6117-5932</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fa-solid fa-envelope fa-2x text-danger me-3"></i>
                        <div>
                            <h5 class="fw-semibold mb-1">Email</h5>
                            <p class="mb-0">
                                <a href="mailto:monsabelclinic@gmail.com" class="text-decoration-none text-dark">
                                    monsabelclinic@gmail.com
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fa-solid fa-location-dot fa-2x text-primary me-3"></i>
                        <div>
                            <h5 class="fw-semibold mb-1">Alamat Cabang 1</h5>
                            <p class="mb-0">Jl. Karya Rakyat No. 46</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fa-solid fa-location-dot fa-2x text-primary me-3"></i>
                        <div>
                            <h5 class="fw-semibold mb-1">Alamat Cabang 2</h5>
                            <p class="mb-0">Jl. Marelan VII Pasar I Tengah No. 75</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="fa-solid fa-clock fa-2x text-warning me-3"></i>
                            <div>
                                <h5 class="fw-semibold mb-1">Jam Operasional</h5>
                                <div class="schedule-item"><span>Senin</span><span>09.00–20.00</span></div>
                                <div class="schedule-item"><span>Selasa</span><span>09.00–20.00</span></div>
                                <div class="schedule-item"><span>Rabu</span><span>09.00–20.00</span></div>
                                <div class="schedule-item"><span>Kamis</span><span>09.00–20.00</span></div>
                                <div class="schedule-item"><span>Jumat</span><span>09.00–20.00</span></div>
                                <div class="schedule-item"><span>Sabtu</span><span>09.00–19.00</span></div>
                                <div class="schedule-item"><span>Minggu</span><span>Tutup</span></div>
                              </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="map-container text-center">
                    <h5 class="fw-semibold mb-3 text-secondary">
                        <i class="fa-solid fa-map-location-dot"></i> Lokasi Kami
                    </h5>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.916718204441!2d98.65887517434913!3d3.606536650172102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131fb50aa3477%3A0xadc43d147acdfe3a!2sdrh.%20Dewi%20Naike%20Nainggolan%2C%20M.Si%20Monsabel%20Pet%20Clinic!5e0!3m2!1sid!2sid!4v1764148386703!5m2!1sid!2sid"
                        width="100%" 
                        height="300" 
                        style="border:0; border-radius:15px;" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection