<!--===== FOOTER AREA STARTS =======-->
<div class="footer3-section-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="footer-instagram-area">
                    <div class="row">
                        <div class="col-lg-6">
                            <form action="/create-lead-message" id="contactFormFooter" method="POST">
                                @csrf
                                <div class="footer-contact-box" data-aos="zoom-in-up" data-aos-duration="1000">
                                    <h3>Kirim Pesan kepada Kami</h3>
                                    <div class="space16"></div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="space16"></div>
                                            <div class="input-area">
                                                <input type="text" name="name" placeholder="Nama Lengkap"
                                                    required />
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="space16"></div>
                                            <div class="input-area">
                                                <input type="email" name="email" required placeholder="Email" />
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="space16"></div>
                                            <div class="input-area">
                                                <input type="number" name="phone" required placeholder="No Hp" />
                                            </div>
                                        </div>

                                        <input type="hidden" name='subject'
                                            value="{{ $detailHouse->residential->name ?? '' }}">
                                        <input type="hidden" name='type' value="{{ $detailHouse->type ?? '' }}">
                                        <input type="hidden" name='house_id' value="{{ $detailHouse->id ?? '' }}">

                                        <div class="col-lg-12">
                                            <div class="space16"></div>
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
                        <div class="col-lg-6">
                            <div class="instagram-images">
                                <div class="row">
                                    <div class="col-lg-5 col-md-6">
                                        <div class="instagram-posts" data-aos="zoom-in-up" data-aos-duration="800">
                                            <div class="img1">
                                                <img src="/img/all-images/others/others-img7.png" alt="">
                                            </div>
                                            <div class="icons">
                                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 col-md-6" data-aos="zoom-in-up" data-aos-duration="1000">
                                        <div class="instagram-posts">
                                            <div class="img1">
                                                <img src="/img/all-images/others/others-img8.png" alt="">
                                            </div>
                                            <div class="icons">
                                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-7 col-md-6" data-aos="zoom-in-up" data-aos-duration="1100">
                                        <div class="instagram-posts">
                                            <div class="img1">
                                                <img src="/img/all-images/others/others-img9.png" alt="">
                                            </div>
                                            <div class="icons">
                                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5 col-md-6" data-aos="zoom-in-up" data-aos-duration="1200">
                                        <div class="instagram-posts">
                                            <div class="img1">
                                                <img src="/img/all-images/others/others-img10.png" alt="">
                                            </div>
                                            <div class="icons">
                                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="space40"></div>
    <div class="footer3-bottom-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="footer-bottom-area">
                        <div class="footer-menu-area">
                            <div class="footer-logo">
                                <a href="{{ url('/') }}"><img src="/img/logo/VeePro2.png" alt=""></a>
                            </div>
                            <div class="footer-menu">
                                <ul>
                                    <li><a href="{{ url('/') }}">Beranda</a></li>
                                    <li class="space24"></li>
                                    <li><a href="{{ url('/apartment/v3') }}">Properti</a></li>
                                    <li class="space24"></li>
                                    {{-- <li><a href="{{ url('/pages/gallery-v1') }}">Galeri</a></li> --}}
                                </ul>
                            </div>
                            <div class="footer-menu">
                                <ul>
                                    <li><a href="{{ url('/pages/contact') }}">Kontak</a></li>
                                    <li class="space24"></li>
                                    <li><a href="{{ url('/blogs/blog') }}">Segera Hadir</a></li>
                                    <li class="space24"></li>
                                    {{-- <li><a href="{{ url('/pages/contact') }}">Kontak</a></li> --}}
                                </ul>
                            </div>
                            <div class="footer-menu2">
                                <ul>
                                    <li><a href="https://maps.app.goo.gl/NEcPZpdvzhTgikTH7"> <span><i
                                                    class="fa-solid fa-location-dot"></i></span>
                                            <span>Kosambi, Karawang <br> Jawa Barat, Indonesia </span></a></li>
                                    <li class="space24"></li>
                                    <li>
                                        <a href="tel:+6282299962824">
                                            <span><i class="fa-solid fa-phone"></i></span>
                                            <span>0822-9996-2824</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="footer-social">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="space48"></div>
                                <div class="copyright-area">
                                    <p>© 2026 VeeProperti. Developed by VeeProperti Team.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('contactFormFooter');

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


<!--===== FOOTER AREA ENDS =======-->
