<!--=====HEADER START=======-->
<header>
    <div class="header-area homepage3 header header-sticky d-none d-lg-block " id="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav id="navbar-example2" class="navbar">
                        <div class="header-elements">
                            <div class="site-logo">
                                <a href="{{ url('/') }}"><img src="/img/logo/VeePro2.png" alt=""></a>
                            </div>
                            <div class="main-menu">
                                <ul>
                                    <li class="nav-item"><a href="{{ url('/#property') }}"
                                            class="nav-link"><span>Properti</span></a></li>
                                    <li class="nav-item"><a href="{{ url('/#amenities') }}"
                                            class="nav-link"><span>Fasilitas</span></a></li>
                                    <li class="nav-item"><a href="{{ url('/#gallery') }}"
                                            class="nav-link"><span>Masterplan</span></a></li>
                                    <li class="nav-item"><a href="{{ url('/#testimonials') }}"
                                            class="nav-link"><span>Testimoni</span></a></li>
                                    <li class="nav-item"><a href="{{ url('/#blogs') }}"
                                            class="nav-link"><span>Info</span></a></li>
                                    <li class="nav-item"><a href="{{ url('/pages/contact') }}"
                                            class="nav-link {{ request()->is('pages/contact') ? 'active' : '' }}"><span>Kontak</span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="btn-area-author">
                                {{-- <div class="search-icon header__search header-search-btn">
                                    <a href="#"><img src="/img/icons/search-icon1.svg" alt="">
                                        <span></span></a>
                                </div> --}}
                                <div class="btn-area1" data-aos="fade-left" data-aos-duration="1200">
                                    <a href="{{ url('/admin') }}" class="header-btn3">Masuk</a>
                                </div>
                            </div>

                            <div class="header-search-form-wrapper">
                                <div class="tx-search-close tx-close"><i class="fa-solid fa-xmark"></i></div>
                                <div class="header-search-container">
                                    <form role="search" class="search-form">
                                        @csrf
                                        <input type="search" class="search-field" placeholder="Cari …" value=""
                                            name="s">
                                        <button type="submit" class="search-submit"><img
                                                src="/img/icons/search-icon1.svg" alt=""></button>
                                    </form>
                                </div>
                            </div>
                            <div class="body-overlay"></div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!--=====HEADER END =======-->

<!--===== MOBILE HEADER STARTS =======-->
<div class="mobile-header mobile-haeder3 d-block d-lg-none">
    <div class="container-fluid">
        <div class="col-12">
            <div class="mobile-header-elements">
                <div class="mobile-logo">
                    <a href="{{ url('/') }}"><img src="/img/logo/VeePro2.png" alt=""></a>
                </div>
                <div class="mobile-nav-icon dots-menu">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-sidebar mobile-sidebar3">
    <div class="logosicon-area">
        <div class="logos">
            <img src="/img/logo/VeePro2.png" alt="">
        </div>
        <div class="menu-close">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    <div class="mobile-nav mobile-nav1">
        <ul class="mobile-nav-list nav-list1">
            <li class="nav-item"><a href="{{ url('/#property') }}" class="nav-link"><span>Properti</span></a></li>
            <li class="nav-item"><a href="{{ url('/#amenities') }}" class="nav-link"><span>Fasilitas</span></a></li>
            <li class="nav-item"><a href="{{ url('/#gallery') }}" class="nav-link"><span>Masterplan</span></a></li>
            <li class="nav-item"><a href="{{ url('/#testimonials') }}" class="nav-link"><span>Testimoni</span></a></li>
            <li class="nav-item"><a href="{{ url('/#blogs') }}" class="nav-link"><span>Info</span></a></li>
            <li class="nav-item"><a href="{{ url('/pages/contact') }}"
                    class="nav-link {{ request()->is('pages/contact') ? 'active' : '' }}"><span>Kontak</span></a>
            </li>
        </ul>

        <div class="allmobilesection">
            {{-- <a href="{{ url('/pages/contact') }}" class="header-btn3">Get Started <span><i
                        class="fa-solid fa-arrow-right"></i></span></a> --}}
            <div class="single-footer">
                <h3>Detail Kontak</h3>
                <div class="footer1-contact-info">
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="contact-info-text">
                            <a href="tel:+6282299962824">0822-9996-2824</a>
                        </div>
                    </div>

                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <a href="mailto:kenzavianda70@gmail.com">kenzavianda70@gmail.com</a>
                        </div>
                    </div>

                    <div class="single-footer">
                        <h3>Lokasi Kantor</h3>

                        <div class="contact-info-single">
                            <div class="contact-info-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="contact-info-text">
                                <a href="#">Kosambi Karawang, Jawa Barat, Indonesia</a>
                            </div>
                        </div>

                    </div>
                    <div class="single-footer">
                        <h3>Social Links</h3>

                        <div class="social-links-mobile-menu">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== MOBILE HEADER STARTS =======-->
