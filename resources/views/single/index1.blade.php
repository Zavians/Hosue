@extends('layouts.base')

@section('body_attribute')
    class="homepage3-body"
@endsection

@section('content')
    @include('layouts.partials.header-single.navbar')

    <!-- ===== HERO AREA STARTS ======= -->
    <div class="header-carousel-area3 owl-carousel">
        <!--HeroArea1-->
        <div class="main-hero-area">
            <div class="img1">
                <img src="/img/all-images/hero/tipe3060.png" alt="" />
            </div>
            <div class="bg-elements">
                <img src="/img/elements/elements7.png" alt="" class="elements2" />
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-md-9">
                        <div class="header-content-area header-heading">
                            <div class="elements">
                                <img src="/img/elements/elements3.png" alt="" />
                            </div>
                            <div class="header-heading2">
                                <h5><i class="fa-solid fa-location-dot"></i>Area Berkembang Kosambi, Karawang, Jawa
                                    Barat
                                </h5>
                                <div class="space20"></div>
                                <h2>Hunian Terjangkau dengan Kualitas Terbaik</h2>
                                <div class="space20"></div>
                                <p>Perpaduan sempurna antara kenyamanan dan kualitas dalam sebuah hunian, dirancang
                                    untuk
                                    mendukung gaya hidup Anda dan keluarga.</p>
                                <div class="space32"></div>
                                <div class="btn-area1">
                                    <a href="{{ url('/pages/contact') }}" class="header-btn3">Booking Survey
                                        Sekarang</a>
                                    {{-- <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube">
                                        <span class="play-btn"><i class="fa-solid fa-play"></i></span>
                                        <span class="text">Video</span>
                                    </a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2"></div>
                    <div class="col-lg-4">
                        <div class="auhtor-box">
                            <div class="others-box">
                                <div class="img3">
                                    <img src="/img/all-images/others/tipe3060.png" alt="" />
                                </div>
                                <div class="text">
                                    <h3>Rumah Minimalis Tipe 30/60</h3>

                                    <div style="height:8px;"></div>

                                    <p
                                        style="
                                            display: inline-flex;
                                            align-items: center;
                                            padding: 10px 18px;
                                            background: linear-gradient(135deg, #fff7e8, #fce7bd);
                                            border: 1px solid #e2bf74;
                                            border-radius: 50px;
                                            font-size: 16px;
                                            font-weight: 600;
                                            color: #2b2b2b;
                                            box-shadow: 0 4px 12px rgba(212, 170, 79, 0.12);
                                        ">
                                        Dengan DP:
                                        <span
                                            style="
                                                color: #c9962b;
                                                font-size: 20px;
                                                font-weight: 800;
                                            ">
                                            0%
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--HeroArea2-->
        <div class="main-hero-area">
            <div class="img1">
                <img src="/img/all-images/hero/tipe3072.png" alt="" />
            </div>
            <div class="bg-elements">
                <img src="/img/elements/elements7.png" alt="" class="elements2" />
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 col-md-9">
                        <div class="header-content-area header-heading">
                            <div class="elements">
                                <img src="/img/elements/elements3.png" alt="" />
                            </div>
                            <div class="header-heading2">
                                <h5><i class="fa-solid fa-location-dot"></i>Area Berkembang Kosambi, Karawang, Jawa
                                    Barat
                                </h5>
                                <div class="space20"></div>
                                <h2>Hunian Terjangkau dengan Kualitas Terbaik</h2>
                                <div class="space20"></div>
                                <p>Perpaduan sempurna antara kenyamanan dan kualitas dalam sebuah hunian, dirancang
                                    untuk
                                    mendukung gaya hidup Anda dan keluarga.</p>
                                <div class="space32"></div>
                                <div class="btn-area1">
                                    <a href="{{ url('/pages/contact') }}" class="header-btn3">Booking Survey
                                        Sekarang</a>
                                    {{-- <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube">
                                        <span class="play-btn"><i class="fa-solid fa-play"></i></span>
                                        <span class="text">Video</span>
                                    </a> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2"></div>
                    <div class="col-lg-4">
                        <div class="auhtor-box">
                            <div class="others-box">
                                <div class="img3">
                                    <img src="/img/all-images/others/tipe3072.png" alt="" />
                                </div>
                                <div class="text">
                                    <h3>Rumah Minimalis Tipe 30/72</h3>
                                    <div class="space10"></div>
                                    <p
                                        style="
                                            display: inline-flex;
                                            align-items: center;
                                            padding: 10px 18px;
                                            background: linear-gradient(135deg, #fff7e8, #fce7bd);
                                            border: 1px solid #e2bf74;
                                            border-radius: 50px;
                                            font-size: 16px;
                                            font-weight: 600;
                                            color: #2b2b2b;
                                            box-shadow: 0 4px 12px rgba(212, 170, 79, 0.12);
                                        ">
                                        Dengan DP:
                                        <span
                                            style="
                                                color: #c9962b;
                                                font-size: 20px;
                                                font-weight: 800;
                                            ">
                                            0%
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- ===== HERO AREA ENDS ======= -->

    <div data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-root-margin="0px 0px -40%"
        data-bs-smooth-scroll="true" class="scrollspy-example bg-body-tertiary rounded-2" tabindex="0">
        <!-- ===== PROPERTY AREA STARTS ======= -->
        <div class="property3-section-area sp6" id="property">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="property-images-area">
                            <div class="img1 reveal image-anime">
                                <img src="/img/all-images/property/tipe3060.png" alt="" />
                            </div>
                            <div class="img2 reveal image-anime">
                                <img src="/img/all-images/property/tipe3072.png" alt="" />
                            </div>
                            <div class="elements reveal image-anime">
                                <img src="/img/elements/elements9.png" alt="" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <div class="property-content heading3">
                            <h5 data-aos="fade-left" data-aos-duration="800">Detail Properti</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">
                                Hunian Nyaman di Kosambi, Karawang
                                <span
                                    style="
                                    display: inline-block;
                                    margin-top: 12px;
                                    padding: 8px 18px;
                                    background: linear-gradient(135deg, #fff7e8, #fce7bd);
                                    border: 1px solid #e2bf74;
                                    border-radius: 50px;
                                    font-size: 20px;
                                    font-weight: 700;
                                    color: #2b2b2b;
                                    box-shadow: 0 4px 12px rgba(212, 170, 79, 0.12);
                                ">
                                    Dengan DP : <span style="color:#c9962b; font-size:28px;">0%</span>
                                </span>
                            </h2>
                            <div class="space16"></div>
                            <p data-aos="fade-left" data-aos-duration="900">Hunian nyaman di lokasi strategis yang
                                dirancang untuk memenuhi kebutuhan Anda dan keluarga.
                                Dibangun dengan perencanaan matang untuk menghadirkan lingkungan yang aman dan nyaman.</p>
                            <div class="space16"></div>
                            <p data-aos="fade-left" data-aos-duration="1000">Berlokasi di Kosambi, Karawang dengan akses
                                mudah ke berbagai fasilitas umum, sekolah, dan area industri.
                                Pilihan tepat untuk hunian sekaligus investasi masa depan.</p>
                            <div class="space32"></div>
                            <div class="btn-area1" data-aos="fade-left" data-aos-duration="1200">
                                <a href="{{ url('/apartment/v3') }}" class="header-btn4">Lihat Properti Kami</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===== PROPERTY AREA ENDS ======= -->

        <!-- ===== SERVICE AREA STARTS ======= -->
        <div class="service3-section-area sp1" id="amenities">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 m-auto">
                        <div class="heading3 text-center space-margin60">
                            <h5 data-aos="fade-left" data-aos-duration="800">Fasilitas</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Fasilitas Hunian</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6" data-aos="zoom-in-up" data-aos-duration="800">
                        <div class="amenities-boxarea">
                            <div class="img1">
                                <img src="/img/all-images/service/service-img4.png" alt="" />
                            </div>
                            <div class="space32"></div>
                            <div class="content-area">
                                <a href="{{ url('/apartment/single') }}">Proyek Baru</a>
                                <div class="space18"></div>
                                <p>Dibangun dengan konsep modern di lokasi strategis, cocok untuk hunian maupun investasi.
                                </p>
                                <h3>01</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="zoom-in-up" data-aos-duration="1000">
                        <div class="space40 d-lg-block d-none"></div>
                        <div class="amenities-boxarea">
                            <div class="img1">
                                <img src="/img/all-images/service/service-img5.png" alt="" />
                            </div>
                            <div class="space32"></div>
                            <div class="content-area">
                                <a href="{{ url('/apartment/single') }}">Lokasi Strategis</a>
                                <div class="space18"></div>
                                <p>
                                    Akses mudah ke berbagai fasilitas umum <br class="d-lg-block d-block" /> menjadikan
                                    hunian lebih praktis dan nyaman.
                                </p>
                                <h3>02</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="zoom-in-up" data-aos-duration="1100">
                        <div class="amenities-boxarea">
                            <div class="img1">
                                <img src="/img/all-images/service/service-img7.png" alt="" />
                            </div>
                            <div class="space32"></div>
                            <div class="content-area">
                                <a href="{{ url('/apartment/single') }}">Taman & Ruang Terbuka</a>
                                <div class="space18"></div>
                                <p>
                                    Area terbuka yang nyaman untuk bersantai dan<br class="d-lg-block d-block" />aktivitas
                                    keluarga di lingkungan yang asri.
                                </p>
                                <h3>03</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="zoom-in-up" data-aos-duration="1200">
                        <div class="space40 d-lg-block d-none"></div>
                        <div class="amenities-boxarea">
                            <div class="img1">
                                <img src="/img/all-images/service/service-img8.png" alt="" />
                            </div>
                            <div class="space32"></div>
                            <div class="content-area">
                                <a href="{{ url('/apartment/single') }}">Keamanan Lingkungan</a>
                                <div class="space18"></div>
                                <p>
                                    Lingkungan yang aman dan nyaman <br class="d-lg-block d-block" /> untuk mendukung
                                    aktivitas serta ketenangan keluarga Anda.
                                </p>
                                <h3>04</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===== SERVICE AREA ENDS ======= -->

        <!-- ===== ABOUT AREA STARTS ======= -->
        <div class="about3-section-area sp6">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 m-auto">
                        <div class="about-header text-center heading3 space-margin60">
                            <h5 data-aos="fade-left" data-aos-duration="800">Properti Terbaik Kami</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Temukan Pilihan Perumahan Subsidi Terbaik untuk Hunian Nyaman
                                Anda</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="about-slider-area owl-carousel">
                            <div class="img1 reveal image-anime">
                                <img src="/img/all-images/about/prettyRoad.png" alt="" />
                            </div>
                            <div class="img1 reveal image-anime">
                                <img src="/img/all-images/about/prettyHome.png" alt="" />
                            </div>
                            <div class="img1 reveal image-anime">
                                <img src="/img/all-images/about/prettyHome2.png" alt="" />
                            </div>
                        </div>
                        <div class="space30"></div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="experience-box">
                                    <h2><span class="counter">25</span>+</h2>
                                    <div class="space12"></div>
                                    <p>Tahun Pengalaman</p>
                                    <div class="space20"></div>
                                    <img src="/img/all-images/about/about-img6.png" alt="" />
                                    <div class="space18"></div>
                                    <p>Klien Kami yang Puas</p>
                                </div>
                                <div class="space30 d-md-none d-block"></div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="about-video-area">
                                    <div class="img1 image-anime reveal">
                                        <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube"><img
                                                src="/img/all-images/about/Type2072New.png" alt="" /></a>
                                    </div>
                                    {{-- <div class="play-btn">
                                        <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube"><i
                                                class="fa-solid fa-play"></i></a>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="space30 d-lg-none d-block"></div>
                        <div class="about-widget-images">
                            <div class="img1 reveal image-anime">
                                <img src="/img/all-images/about/Type3060New.png" alt="" />
                            </div>
                            <div class="content-area">
                                <div class="text">
                                    <a href="{{ url('/apartment/single') }}">Rumah Minimalis Tipe 30/60</a>
                                    <div class="space20"></div>
                                    <ul>
                                        <li>
                                            <a href="#"><img src="/img/icons/bed-icon1.svg" alt="" />
                                                x2</a> <span>|</span>
                                        </li>
                                        <li>
                                            <a href="#"><img src="/img/icons/bat-icon1.svg" alt="" />
                                                x1</a> <span>|</span>
                                        </li>
                                        <li>
                                            <a href="#"><img src="/img/icons/squre-icon1.svg" alt="" />
                                                Luas Tanah 60 m²</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="arrow">
                                    <a href="{{ url('/apartment/v3') }}"><i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="elements3">
                                <img src="/img/elements/elements3.png" alt="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===== ABOUT AREA ENDS ======= -->

        <!-- ===== GALLERY AREA STARTS ======= -->
        <div class="gallery3-section-area" id="gallery">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 m-auto">
                        <div class="gallery-header heading2 text-center">
                            <h5 data-aos="fade-left" data-aos-duration="800">Siteplan Hunian</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Masterplan Kawasan</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rotate-img-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="rotate-img">
                            <iframe src="/img/all-images/gallery/SiteplanPCA.png"></iframe>
                            <img src="/img/elements/elements3.png" alt="" class="elements3" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="space100 d-lg-block d-none"></div>
        <div class="space50 d-lg-none d-block"></div>
        <!-- ===== GALLERY AREA ENDS ======= -->

        <!-- ===== TESTIMONIAL AREA STARTS ======= -->
        <div class="testimonial3-section-area sp6" id="testimonials">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="testimonia-header heading3">
                            <h5 data-aos="fade-left" data-aos-duration="800">Testimoni Pelanggan</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Apa Kata Klien Kami Tentang Properti Kami</h2>
                            <div class="space16"></div>
                            <p data-aos="fade-left" data-aos-duration="1000">
                                Rasakan kenyamanan hunian dengan fasilitas yang dirancang untuk menunjang <br
                                    class="d-lg-block d-none" /> kehidupan yang lebih praktis, aman, dan nyaman.
                            </p>
                            <div class="space32"></div>
                            <div class="btn-area1" data-aos="fade-left" data-aos-duration="1200">
                                {{-- <a href="{{ url('/pages/testimonial') }}" class="header-btn4">Lihat Semua Review Penghuni</a> --}}
                            </div>
                        </div>
                        <div class="space86"></div>
                        <div class="testimonial-video-area" data-aos="zoom-in-up" data-aos-duration="1000">
                            <div class="img1">
                                <img src="/img/all-images/testimonial/testimonial-img3.png" alt="" />
                            </div>
                            <div class="icons">
                                <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube"><i
                                        class="fa-solid fa-play"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- ===== TESTIMONIAL AREA Slide Starts ======= -->
                    <div class="col-lg-1"></div>
                    <div class="col-lg-6">
                        <div class="testimonial-arrow-area" data-aos="zoom-in-up" data-aos-duration="1000">
                            <div class="testimonial3-vertical-slider">
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img4.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Siti Rahma</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Sangat merekomendasikan rumah subsidi & komersil di sini!</span>
                                    <div class="space16"></div>
                                    <p>“Pelayanan ramah, proses cepat, dan rumah sesuai harapan.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img5.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Andi Saputra</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Pelayanan cepat dan proses mudah</span>
                                    <div class="space16"></div>
                                    <p>“Proses KPR dibantu sampai selesai, sangat memudahkan.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img4.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Dewi Lestari</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Hunian strategis dengan fasilitas lengkap</span>
                                    <div class="space16"></div>
                                    <p>“Lokasi strategis dan kualitas bangunan cukup bagus.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img5.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Rizky Pratama</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Rumah komersil dengan lokasi strategis</span>
                                    <div class="space16"></div>
                                    <p>“Saya sangat puas dengan pelayanan yang diberikan.
                                        Proses pembelian rumah berjalan cepat dan tanpa kendala.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img4.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Nadia Putri</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Hunian nyaman untuk keluarga</span>
                                    <div class="space16"></div>

                                    <p>“Lingkungan perumahan bersih dan aman untuk anak-anak.
                                        Kualitas bangunan juga sesuai dengan yang ditawarkan.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="testimonial-vertical">
                                    <div class="verical-boxarea">
                                        <div class="images-area">
                                            <div class="img1">
                                                <img src="/img/all-images/testimonial/testimonial-img5.png"
                                                    alt="" />
                                            </div>
                                            <div class="text">
                                                <a href="#">Fajar Hidayat</a>
                                                <p>Pelanggan Puas</p>
                                            </div>
                                        </div>
                                        <div class="quito">
                                            <img src="/img/icons/quoto-icon2.svg" alt="" />
                                        </div>
                                    </div>
                                    <div class="space24"></div>
                                    <span>Pelayanan ramah dan profesional</span>
                                    <div class="space16"></div>
                                    <p>“Tim sangat membantu dalam proses survei hingga akad.
                                        Harga rumah terjangkau dengan fasilitas yang cukup lengkap.”</p>
                                    <div class="space24"></div>
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="testimonial-arrows">
                                <div class="testimonial-prev-arrow">
                                    <button><i class="fa-solid fa-angle-up"></i></button>
                                </div>
                                <div class="testimonial-next-arrow">
                                    <button><i class="fa-solid fa-angle-down"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===== TESTIMONIAL AREA ENDS ======= -->

        <!-- ===== OTHERS AREA STARTS ======= -->
        <div class="others3-section-area sp5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="images-area">
                            <div class="img1 image-anime reveal">
                                <img src="/img/all-images/others/tipe3060.png" alt="" />
                            </div>
                            <div class="img2 image-anime reveal">
                                <img src="/img/all-images/others/tipe3072.png" alt="" />
                            </div>
                            <div class="elements">
                                <img src="/img/elements/elements8.png" alt="" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5">
                        <div class="others-header heading3">
                            <h5 data-aos="fade-left" data-aos-duration="800">Jadwalkan Kunjungan</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Rumah Impian Anda Menanti, Jadwalkan Kunjungan Sekarang</h2>
                            <div class="space16"></div>
                            <p data-aos="fade-left" data-aos-duration="1000">Nikmati hunian nyaman dengan fasilitas
                                lengkap yang dirancang untuk memenuhi kebutuhan keluarga Anda, baik untuk rumah subsidi
                                maupun komersial</p>
                            <div class="space24"></div>
                            <div class="btn-area1" data-aos="fade-left" data-aos-duration="1200">
                                <a href="{{ url('/pages/contact') }}" class="header-btn3">Atur Jadwal Kunjungan</a>
                                {{-- <a href="https://www.youtube.com/watch?v=Y8XpQpW5OVY" class="popup-youtube">
                                    <span class="play-btn"><i class="fa-solid fa-play"></i></span>
                                    <span class="text">Video</span>
                                </a> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===== OTHERS AREA ENDS ======= -->

        <!-- ===== BLOG AREA STARTS ======= -->
        <div class="blog3-section-area sp7" id="blogs">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 m-auto">
                        <div class="blog-header text-center heading3 space-margin60">
                            <h5 data-aos="fade-left" data-aos-duration="800">Segera Hadir</h5>
                            <div class="space20"></div>
                            <h2 class="text-anime-style-3">Artikel & Informasi Terbaru</h2>
                        </div>
                    </div>
                </div>
                {{-- <div class="row">
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-duration="800">
                        <div class="blog-boxarea">
                            <div class="img1 image-anime">
                                <img src="/img/all-images/blog/blog-img1.png" alt="" />
                            </div>
                            <div class="content-area">
                                <ul>
                                    <li>
                                        <a href="#"><img src="/img/icons/user.svg" alt="" /> Joe Root</a>
                                        <span>|</span>
                                    </li>
                                    <li>
                                        <a href="#"><img src="/img/icons/calender.svg" alt="" /> 16 April,
                                            2024</a>
                                    </li>
                                </ul>
                                <div class="space20"></div>
                                <a href="{{ url('/blogs/single') }}">How Luxury Suite Offers the Perfect Blend the
                                    Comfort</a>
                                <div class="space24"></div>
                                <a href="{{ url('/blogs/single') }}" class="readmore">Read More <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-duration="1000">
                        <div class="blog-boxarea">
                            <div class="img1 image-anime">
                                <img src="/img/all-images/blog/blog-img2.png" alt="" />
                            </div>
                            <div class="content-area">
                                <ul>
                                    <li>
                                        <a href="#"><img src="/img/icons/user.svg" alt="" /> Joe Root</a>
                                        <span>|</span>
                                    </li>
                                    <li>
                                        <a href="#"><img src="/img/icons/calender.svg" alt="" /> 16 April,
                                            2024</a>
                                    </li>
                                </ul>
                                <div class="space20"></div>
                                <a href="{{ url('/blogs/single') }}">Guest Spotlight: Memorable Moments at Luxury Suite
                                    Villa</a>
                                <div class="space24"></div>
                                <a href="{{ url('/blogs/single') }}" class="readmore">Read More <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="zoom-in-up" data-aos-duration="1200">
                        <div class="blog-boxarea">
                            <div class="img1 image-anime">
                                <img src="/img/all-images/blog/blog-img3.png" alt="" />
                            </div>
                            <div class="content-area">
                                <ul>
                                    <li>
                                        <a href="#"><img src="/img/icons/user.svg" alt="" /> Joe Root</a>
                                        <span>|</span>
                                    </li>
                                    <li>
                                        <a href="#"><img src="/img/icons/calender.svg" alt="" /> 16 April,
                                            2024</a>
                                    </li>
                                </ul>
                                <div class="space20"></div>
                                <a href="{{ url('/blogs/single') }}">Behind the Scenes: The Art of Creating Luxury Suite
                                    Villa</a>
                                <div class="space24"></div>
                                <a href="{{ url('/blogs/single') }}" class="readmore">Read More <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <!-- ===== BLOG AREA ENDS ======= -->

        @include('layouts.partials.footer')
    </div>
@endsection
