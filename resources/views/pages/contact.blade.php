@extends('layouts.landing')


@section('content')
    @include('layouts.partials.header-single.navbar')
    <!-- ===== HERO AREA STARTS ======= -->
    <div class="inner-main-hero-area">
        <div class="img1">
            <img src="/img/all-images/hero/hero-img1.png" alt="" />
        </div>
        <div class="img2">
            <img src="/img/all-images/hero/hero-img2.png" alt="" />
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="inner-heading header-heading">
                        <h2>Hubungi Kami</h2>
                        <div class="space24"></div>
                        <p>
                            <a href="{{ url('/') }}">Beranda <i class="fa-solid fa-angle-right"></i></a> <a
                                href="{{ url('/blogs/blog') }}"">Kontak</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-2"></div>
                <div class="col-lg-4">
                    <div class="auhtor-box">
                        <div class="others-box">
                            <div class="img3">
                                <img src="/img/all-images/others/others-img1.png" alt="" />
                            </div>
                            <div class="text">
                                <h3>Perumahan Subsidi</h3>
                                <div class="space10"></div>
                                <p
                                    style="
                                    display:inline-flex;
                                    align-items:center;
                                    gap:8px;
                                    background:#ff6b00;
                                    color:#fff;
                                    padding:14px 28px;
                                    border-radius:50px;
                                    font-weight:800;
                                    letter-spacing:1px;
                                    font-size:16px;
                                    box-shadow:0 10px 25px rgba(255,107,0,0.45);
                                    text-transform:uppercase;
                                ">
                                    DP 0% • Promo Spesial Rumah Impian
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===== HERO AREA ENDS ======= -->

    <!-- ===== CONTACT AREA STARTS ======= -->
    <div class="contact-inner-area sp6">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-inner-boxarea">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <form id="leadForm" action="/create-lead-message" method="POST">
                                    @csrf
                                    <div class="contact-input-section">
                                        <h3>Kirim Pesan</h3>
                                        <div class="space16"></div>
                                        <p>
                                            Hubungi kami hari ini dan mulai perjalanan Anda menuju hunian urban terbaik.
                                            <br />
                                            Tim kami siap membantu menjawab pertanyaan Anda serta menjadwalkan survei atau
                                            kunjungan lokasi.
                                        </p>
                                        <div class="space12"></div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="space20"></div>
                                                <div class="input-area">
                                                    <input type="text" name="name" placeholder="Nama Lengkap"
                                                        required />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="space20"></div>
                                                <div class="input-area">
                                                    <input type="email" name="email" required placeholder="Email" />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="space20"></div>
                                                <div class="input-area">
                                                    <input type="number" name="phone" required placeholder="No Hp" />
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="space20"></div>
                                                <div class="input-area">
                                                    <select name="subject" class="nice-select" required>
                                                        <option value="1" data-display="Subject*">All</option>
                                                        @foreach ($residentials as $residential)
                                                            <option value="{{ $residential->name }}">
                                                                {{ $residential->name }}
                                                            </option>
                                                        @endforeach
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="space20"></div>
                                                <div class="input-area">
                                                    <textarea placeholder="Pesan*" name="message" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="space32"></div>
                                                <div class="input-area text-end">
                                                    <button type="submit" class="header-btn4">Kirim Pesan</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                            <div class="col-lg-4">
                                <div class="contact-box">
                                    <div class="icons">
                                        <img src="/img/icons/contact-icon1.svg" alt="" />
                                    </div>
                                    <div class="content">
                                        <p>Hubungi</p>
                                        <a href="tel:{{ $contacts->phone_no }}">{{ $contacts->phone_no }}</a>
                                    </div>
                                </div>
                                <div class="space20"></div>
                                <div class="contact-box">
                                    <div class="icons">
                                        <img src="/img/icons/contact-icon2.svg" alt="" />
                                    </div>
                                    <div class="content">
                                        <p>Email</p>
                                        <a href="mailto:{{ $contacts->email }}">{{ $contacts->email }}</a>
                                    </div>
                                </div>
                                <div class="space20"></div>
                                <div class="contact-box">
                                    <div class="icons">
                                        <img src="/img/icons/contact-icon3.svg" alt="" />
                                    </div>
                                    <div class="content">
                                        <p>Jadwal Kunjungan</p>
                                        <a href="#">Layanan Dukungan 24/7 Kapan Saja</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space80"></div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="contact-author-box">
                        <div class="img1">
                            <img src="/img/all-images/testimonial/testimonial-img2.png" alt="" />
                        </div>
                        <div class="space24"></div>
                        <p>Nama saya Agen Vee, agen properti rumah komersil dan subsidi. Saya siap membantu dan menjawab
                            semua pertanyaan Anda.
                        </p>
                        <div class="space32"></div>
                        <div class="btn-area1">
                            <a href="https://wa.me/6282299962824?text=Halo%20Vee%20Properti%0A%0ASource%20:%20VeeProperti.id%0APesan%20:%20Saya%20ingin%20menanyakan%20detail%20properti%20yang%20tersedia.%20Mohon%20informasinya.%20Terima%20kasih."
                                target="_blank">
                                <img src="/img/icons/whatsapp.svg" alt="" />
                                Tanya via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="maps-area">
                        <iframe
                            src="https://maps.google.com/maps?q=-6.360712408142405,107.39348131164361&z=15&output=embed"
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== CONTACT AREA ENDS ======= -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('leadForm');

            if (form) {

                form.addEventListener('submit', async function(e) {

                    e.preventDefault();

                    const formData = new FormData(form);

                    try {

                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]')
                                    .value,
                                'Accept': 'application/json'
                            }
                        });

                        const result = await response.json();

                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: result.message,
                            showConfirmButton: false,
                            timer: 3000
                        });

                        form.reset();

                    } catch (error) {

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Terjadi kesalahan'
                        });
                    }

                });

            }

        });
    </script>
@endsection
