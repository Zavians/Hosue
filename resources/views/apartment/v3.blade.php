@extends('layouts.base')

@section('body_attribute')
    class="homepage3-body"
@endsection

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
                        <h2>Temukan Hunian Impian Anda</h2>
                        <div class="space24"></div>
                        <p>
                            <a href="{{ url('/') }}">Properti <i class="fa-solid fa-angle-right"></i></a> <a
                                href="{{ url('/apartment/v3') }}">Katalog VeeProperti</a>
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

    <!-- ===== APARTMENT AREA STARTS ======= -->
    <div class="apartment-inner2-section-area sp7 bg2">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="apartment-list-area space-margin60">
                        <div class="select-area">
                            <select id="residentialFilter" class="nice-select">
                                <option value="all">Semua Proyek</option>
                                {{-- @foreach ($residentials as $residential)
                                    <option value="{{ $residential->id }}">
                                        {{ $residential->name }}
                                    </option>
                                @endforeach --}}
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" id="houseContainer">
                @foreach ($houses as $house)
                    <div class="col-lg-4 col-md-6">
                        <div class="apartment-boxarea">
                            <div class="img1" style="width:100%; height:250px; overflow:hidden; border-radius:10px;">
                                @php
                                    $images = $house->attachment ?? [];
                                @endphp
                                <img src="{{ asset('storage/' . ($house->attachment[0] ?? 'default.png')) }}" />
                            </div>

                            <div class="content-area">
                                <a href="{{ url('/apartment/single/' . $house->slug) }}"
                                    style="
                                            display:block;
                                            overflow:hidden;
                                            text-overflow:ellipsis;
                                            white-space:nowrap;
                                        ">
                                    {{ $house->name }}
                                </a>
                                <div class="space16"></div>
                                <ul style="padding:0; margin:0; list-style:none;">
                                    <li>
                                        <a href="#"
                                            style="
                                                    display:flex;
                                                    align-items:flex-start;
                                                    gap:10px;
                                                    text-decoration:none;
                                                    line-height:1.5;
                                                ">

                                            <img src="/img/icons/location1.svg"
                                                style="
                                                        width:18px;
                                                        margin-top:3px;
                                                        flex-shrink:0;
                                                    " />

                                            <span
                                                style="
                                                        color:#222;
                                                        display:-webkit-box;
                                                        -webkit-line-clamp:1;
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
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- ===== APARTMENT AREA ENDS ======= -->

    <!-- ===== SERVICE AREA STARTS ======= -->
    <div class="service3-section-area sp1">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 m-auto">
                    <div class="heading3 text-center space-margin60">
                        <h5 data-aos="fade-left" data-aos-duration="800">Villa amenities</h5>
                        <div class="space20"></div>
                        <h2 class="text-anime-style-3">Our Property Amenities</h2>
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
                            <a href="{{ url('/apartment/single') }}">New Construction</a>
                            <div class="space18"></div>
                            <p>
                                Discover the epitome of luxury living at Luxury, <br class="d-lg-block d-block" /> every
                                detail .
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
                            <a href="{{ url('/apartment/single') }}">Swimming Pool</a>
                            <div class="space18"></div>
                            <p>
                                Explore our meticulously best <br class="d-lg-block d-block" /> designed spaces and
                                indulge.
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
                            <a href="{{ url('/apartment/single') }}">Fitness Facilities</a>
                            <div class="space18"></div>
                            <p>
                                Uncover the essence of luxury <br class="d-lg-block d-block" /> as you explore our
                                exclusive.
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
                            <a href="{{ url('/apartment/single') }}">Eco Construction</a>
                            <div class="space18"></div>
                            <p>
                                Step into sophistication and <br class="d-lg-block d-block" /> serenity at new
                                construction.
                            </p>
                            <h3>04</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===== SERVICE AREA ENDS ======= -->

    <script>
        document.getElementById('residentialFilter').addEventListener('change', function() {
            let id = this.value;

            fetch(`/apartment/v3/filter?residentials_id=${id}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    data.forEach(house => {

                        let image = house.attachment?.[0] ?? 'default.png';

                        html += `
                    <div class="col-lg-4 col-md-6">
                        <div class="apartment-boxarea">
                            <div class="img1">
                                <img src="/storage/${image}" />
                            </div>

                            <div class="content-area">
                                <a href="#">${house.name}</a>
                                <div class="space16"></div>
                                <ul>
                                    <li>
                                        <a href="#">
                                            <img src="/img/icons/location1.svg" />
                                            ${house.address}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
                    });

                    document.getElementById('houseContainer').innerHTML = html;
                });
        });
    </script>
@endsection
