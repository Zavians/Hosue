@extends('layouts.landing')

@section('content')
    <!-- ===== HERO AREA STARTS ======= -->
    <div class="inner-main-hero-area">
        <div class="img1">
            <img src="/img/all-images/hero/hero-img1.png" alt="" />
        </div>
        <div class="img2 d-lg-block d-none">
            <img src="/img/all-images/hero/hero-img2.png" alt="" />
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="inner-heading header-heading">
                        <h2>{{ $detailHouse->name }}</h2>
                        <div class="space24"></div>
                        <p>
                            <a href="{{ url('/') }}">Home <i class="fa-solid fa-angle-right"></i></a>
                            <a>{{ $detailHouse->residential->name }}<i class="fa-solid fa-angle-right"></i></a> <a
                                href="{{ url('/apartment/v1') }}">{{ $detailHouse->name }}</a>
                        </p>
                    </div>
                </div>
                <div class="col-lg-2"></div>
                <div class="col-lg-4">
                    <div class="auhtor-box d-lg-block d-none">
                        <div class="others-box">
                            <div class="img3">
                                <img src="/img/all-images/others/others-img1.png" alt="" />
                            </div>
                            <div class="text">
                                <h3>{{ $detailHouse->residential->name }}</h3>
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

    <!-- ===== APARTMENT AREA STARTS ======= -->
    <div class="apartment-details-left sp6">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto">
                    <div class="apartment-author-area pdright">
                        @php
                            $images = is_array($detailHouse->attachment)
                                ? $detailHouse->attachment
                                : json_decode($detailHouse->attachment, true);

                            $firstImage = $images[0] ?? 'default.png';
                        @endphp

                        <div class="img1">
                            <div class="img3">
                                <img src="{{ asset('storage/' . $firstImage) }}" alt="{{ $detailHouse->name }}">
                            </div>
                        </div>
                        <div class="space40"></div>
                        <h2>{{ $detailHouse->name }}</h2>
                        <div class="space20"></div>
                        {!! $html !!}
                        <div class="space16"></div>
                        <p>Rumah subsidi ini hadir dengan desain modern dan tata ruang yang nyaman untuk keluarga.
                            Didukung fasilitas fungsional, lingkungan yang asri, serta kualitas bangunan yang baik untuk
                            memberikan kenyamanan dan keamanan dalam jangka panjang.</p>
                        <div class="space40"></div>
                        <h3>Fasilitas Properti {{ $detailHouse->name }}</h3>
                        <div class="space20"></div>
                        <p>
                            {{ $detailHouse->name }} hadir dengan berbagai fasilitas nyaman dan fungsional untuk menunjang
                            kebutuhan keluarga modern. Berikut beberapa fasilitas yang ditawarkan:
                        </p>
                        <div class="space20"></div>
                        <div class="row">

                            @php
                                $features = explode(',', $detailHouse->feature);
                                $chunks = array_chunk($features, ceil(count($features) / 2));
                            @endphp

                            <div class="col-lg-6 col-md-6">
                                @foreach ($chunks[0] as $feature)
                                    <div class="list-area">
                                        <div class="text">
                                            <a href="#">{{ trim($feature) }}</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="col-lg-6 col-md-6">
                                @if (isset($chunks[1]))
                                    @foreach ($chunks[1] as $feature)
                                        <div class="list-area">
                                            <div class="text">
                                                <a href="#">{{ trim($feature) }}</a>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                        </div>
                        <div class="space40"></div>
                        <h3>Galeri Detail Hunian & Tampak Rumah</h3>
                        <div class="space20"></div>
                        <p>
                            Lihat berbagai detail dan tampilan hunian mulai dari tampak depan rumah, desain bangunan,
                            hingga area sekitar yang dirancang untuk memberikan kenyamanan bagi penghuni.
                        </p>
                        <div class="space10"></div>
                        @php
                            $images = is_array($detailHouse->attachment)
                                ? $detailHouse->attachment
                                : json_decode($detailHouse->attachment, true);
                        @endphp

                        <div class="apartment-slider owl-carousel">

                            @foreach ($images as $image)
                                <div class="item">
                                    <img src="{{ asset('storage/' . $image) }}" alt="{{ $detailHouse->name }}"
                                        class="img-fluid"
                                        style="
                                                width:100%;
                                                height:400px;
                                                object-fit:cover;
                                                border-radius:16px;
                                            " />
                                </div>
                            @endforeach

                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===== APARTMENT AREA ENDS ======= -->

    <!-- ===== APARTMENT AREA STARTS ======= -->
    <div class="apartment-inner2-section-area sp7 bg1">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 m-auto">
                    <div class="heading3 space-margin60 text-center">
                        <h5>Perumahan</h5>
                        <div class="space20"></div>
                        <h2>Properti Terbaru Kami</h2>
                    </div>
                </div>
            </div>
            <div class="row" id="houseContainer">
                @foreach ($houses as $house)
                    <div class="col-lg-4 col-md-6 mb-4 d-flex">

                        <div class="apartment-boxarea"
                            style="
                    width:100%;
                    border-radius:20px;
                    overflow:hidden;
                    display:flex;
                    flex-direction:column;
                    background:#fff;
                    height:100%;
                ">

                            {{-- IMAGE --}}
                            <div class="img1"
                                style="
                                            height:280px;
                                            overflow:hidden;
                                        ">

                                @php
                                    $images = $house->attachment ?? [];
                                @endphp

                                <img src="{{ asset('storage/' . ($images[0] ?? 'default.png')) }}"
                                    alt="{{ $house->name }}"
                                    style="
                                            width:100%;
                                            height:100%;
                                            object-fit:cover;
                                        ">
                            </div>

                            {{-- CONTENT --}}
                            <div class="content-area"
                                style="
                                        padding:24px;
                                        flex:1;
                                        display:flex;
                                        flex-direction:column;
                                    ">

                                {{-- TITLE --}}
                                <a href="{{ url('/apartment/single/' . $house->slug) }}"
                                    style="
                                            font-size:28px;
                                            font-weight:700;
                                            color:#111;
                                            line-height:1.4;
                                            text-decoration:none;

                                            display:-webkit-box;
                                            -webkit-line-clamp:2;
                                            -webkit-box-orient:vertical;
                                            overflow:hidden;

                                            min-height:58px;
                                        ">
                                    {{ $house->name }}
                                </a>

                                <div class="space16"></div>

                                {{-- ADDRESS --}}
                                <ul
                                    style="
                                            padding:0;
                                            margin:0;
                                            list-style:none;
                                        ">
                                    <li
                                        style="
                                                min-height:60px;
                                                display:flex;
                                                align-items:flex-start;
                                            ">
                                        <a href="#"
                                            style="
                                                    display:flex;
                                                    align-items:flex-start;
                                                    gap:10px;
                                                    text-decoration:none;
                                                    width:100%;
                                                ">

                                            <img src="/img/icons/location1.svg"
                                                style="
                                                        width:18px;
                                                        margin-top:4px;
                                                        flex-shrink:0;
                                                    " />

                                            <span
                                                style="
                                                        color:#555;
                                                        line-height:1.6;

                                                        display:-webkit-box;
                                                        -webkit-line-clamp:2;
                                                        -webkit-box-orient:vertical;

                                                        overflow:hidden;
                                                        text-overflow:ellipsis;
                                                    ">
                                                {{ $house->residential->address }}
                                            </span>

                                        </a>
                                    </li>
                                </ul>

                            </div>

                            {{-- BUTTON --}}
                            <div class="arrow"
                                style="
                                                        padding:0 24px 24px;
                                                    ">
                                <a href="{{ url('/apartment/single/' . $house->slug) }}"
                                    style="
                                                            display:inline-flex;
                                                            align-items:center;
                                                            justify-content:center;
                                                            padding:12px 22px;
                                                            border-radius:12px;
                                                        ">
                                    Lihat
                                </a>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- ===== APARTMENT AREA ENDS ======= -->

    <!-- WAJIB: JQuery dulu -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
        window.onload = function() {

            $('.apartment-slider').owlCarousel({
                loop: true,
                margin: 20,

                // tampil 2 gambar
                items: 2,

                // geser 2 gambar
                slideBy: 2,

                autoplay: true,
                autoplayTimeout: 3000,
                smartSpeed: 700,

                dots: true,
                nav: false,

                responsive: {
                    0: {
                        items: 1,
                        slideBy: 1
                    },
                    768: {
                        items: 2,
                        slideBy: 2
                    }
                }
            });

        };
    </script>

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
