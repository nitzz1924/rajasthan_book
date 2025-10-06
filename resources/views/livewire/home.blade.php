@extends('layouts.header')
@section('website-main-content')
    {{-- Because she competes with no one, no one can compete with her. --}}

    <section class="bg-liner">
        <div class="container">
            <div class="row">
                <div class="col-xxxl-11 mx-auto text-center text-white py-5">
                    <h1 class="display-2 fw-bold">Advanced Matka Predictor</h1>
                    <p class="pb-3 fs-5">AI-powered predictions with Pattern Analysis, Hot/Cold Strategy, Final Number &
                        Tomorrow Simulation</p>
                    <div class="  px-lg-5 py-5 px-2 position-relative overflow-hidden"
                        style="background-image: url('{{ asset('assets/img/svg/Rectangle 20.png') }}');background-size: 100% 100%">
                        <h1 class="h2 mb-4"><img src="{{ asset('assets/img/icon/Group.png') }}" alt=""> Select Matka
                            Game
                        </h1>
                        <div class="slide">
                            <div class="d-flex mainbox w-100">
                                @php
                                    $liners = [
                                        'green-liner',
                                        'yellow-liner',
                                        'blue-liner',
                                        'purple-liner',
                                        'pink-liner',
                                        'orange-liner',
                                        'red-liner',
                                        'teal-liner',
                                        'blue-liner',
                                        'indigo-liner',
                                        'light-blue-liner'
                                    ];

                                @endphp

                                @foreach ($games as $game)
                                    @php
                                        $linerClass = $liners[$loop->index];
                                        // Use 'green-liner' for the first 5 games, then random for the rest

                                    @endphp
                                    <div class="px-2 box @if ($loop->first) active @endif">
                                        <div class="content pb-lg-5 pb-4  {{ $linerClass }}">

                                            <div style="background-image: url('{{ asset('assets/uploads/games/' . $game->image) }}');background-size: cover;background-position: center;"
                                                class="hero-img btn-name">

                                            </div>
                                            <div class="text-white mt-lg-5 mt-4 d-flex align-items-center">
                                                <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill">
                                                    <img src="{{ asset('assets/img/svg/' . $game->icon) }}" alt=""
                                                        style="width: 30px; height: 30px;">

                                                    <span class="opacity-0">
                                                        {{ $game->name }}
                                                    </span>
                                                </button>
                                                <button class="btn-arrow rounded-circle border-0  fs-3 text-white"><i
                                                        class="fa-solid fa-arrow-right"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                {{-- <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4 pink-liner">
                                        <div style="   box-shadow: 0px 0px 8px #B334A5; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (1).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">
                                        </div>
                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #B334A5;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M13.5 3.375L11.349 9.91462C11.2389 10.2493 11.0518 10.5535 10.8026 10.8026C10.5535 11.0518 10.2493 11.2389 9.91462 11.349L3.375 13.5L9.91462 15.651C10.2493 15.7611 10.5535 15.9482 10.8026 16.1974C11.0518 16.4465 11.2389 16.7507 11.349 17.0854L13.5 23.625L15.651 17.0854C15.7611 16.7507 15.9482 16.4465 16.1974 16.1974C16.4465 15.9482 16.7507 15.7611 17.0854 15.651L23.625 13.5L17.0854 11.349C16.7507 11.2389 16.4465 11.0518 16.1974 10.8026C15.9482 10.5535 15.7611 10.2493 15.651 9.91462L13.5 3.375Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M5.625 3.375V7.875" stroke="white" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M21.375 19.125V23.625" stroke="white" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M3.375 5.625H7.875" stroke="white" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M19.125 21.375H23.625" stroke="white" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <span class="opacity-0">
                                                    Main Game
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #B334A5;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4   yellow-liner ">
                                        <div style="   box-shadow: 0px 0px 8px #CAB323; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (2).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">
                                        </div>

                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #CAB323;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_258_2980)">
                                                        <path
                                                            d="M9.50008 0.791687V2.37502M9.50008 16.625V18.2084M3.34091 3.34085L4.46508 4.46502M14.5351 14.535L15.6593 15.6592M0.791748 9.50002H2.37508M16.6251 9.50002H18.2084M3.34091 15.6592L4.46508 14.535M14.5351 4.46502L15.6593 3.34085M13.4584 9.50002C13.4584 11.6861 11.6862 13.4584 9.50008 13.4584C7.31395 13.4584 5.54175 11.6861 5.54175 9.50002C5.54175 7.31389 7.31395 5.54169 9.50008 5.54169C11.6862 5.54169 13.4584 7.31389 13.4584 9.50002Z"
                                                            stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_258_2980">
                                                            <rect width="19" height="19" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                                <span class="opacity-0">
                                                    Milan Day
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #CAB323;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4  light-blue-liner">
                                        <div style="   box-shadow: 0px 0px 8px #1FF0FF; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (3).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">

                                        </div>
                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #1C99C8;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M18.375 11.1912C18.2374 12.6807 17.6784 14.1001 16.7635 15.2834C15.8486 16.4668 14.6156 17.3651 13.2088 17.8732C11.802 18.3814 10.2795 18.4784 8.8196 18.1528C7.35968 17.8273 6.02266 17.0927 4.96498 16.0351C3.90731 14.9774 3.17273 13.6404 2.8472 12.1804C2.52168 10.7205 2.61866 9.19807 3.12681 7.79126C3.63496 6.38445 4.53326 5.15145 5.7166 4.23653C6.89993 3.32162 8.31936 2.76264 9.80879 2.625C8.93677 3.80473 8.51715 5.25827 8.62625 6.72124C8.73535 8.18421 9.36592 9.55943 10.4033 10.5968C11.4406 11.6341 12.8158 12.2647 14.2788 12.3738C15.7418 12.4829 17.1953 12.0633 18.375 11.1912Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span class="opacity-0">
                                                    Milan Night
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #1C99C8;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4  pink-liner">
                                        <div style="   box-shadow: 0px 0px 8px #B334A5; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (4).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">
                                        </div>

                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #B334A5;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_258_3148)">
                                                        <path
                                                            d="M8.49992 0.708374V2.12504M8.49992 14.875V16.2917M2.98909 2.98921L3.99492 3.99504M13.0049 13.005L14.0108 14.0109M0.708252 8.50004H2.12492M14.8749 8.50004H16.2916M2.98909 14.0109L3.99492 13.005M13.0049 3.99504L14.0108 2.98921M12.0416 8.50004C12.0416 10.456 10.4559 12.0417 8.49992 12.0417C6.54391 12.0417 4.95825 10.456 4.95825 8.50004C4.95825 6.54403 6.54391 4.95837 8.49992 4.95837C10.4559 4.95837 12.0416 6.54403 12.0416 8.50004Z"
                                                            stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_258_3148">
                                                            <rect width="17" height="17" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                                <span class="opacity-0">
                                                    Rajdhani Day
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #B334A5;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4   yellow-liner">
                                        <div style="  box-shadow: 0px 0px 8px #CA9720; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (5).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">

                                        </div>
                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #CA9720;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M18.375 11.1912C18.2374 12.6807 17.6784 14.1001 16.7635 15.2834C15.8486 16.4668 14.6156 17.3651 13.2088 17.8732C11.802 18.3814 10.2795 18.4784 8.8196 18.1528C7.35968 17.8273 6.02266 17.0927 4.96498 16.0351C3.90731 14.9774 3.17273 13.6404 2.8472 12.1804C2.52168 10.7205 2.61866 9.19807 3.12681 7.79126C3.63496 6.38445 4.53326 5.15145 5.7166 4.23653C6.89993 3.32162 8.31936 2.76264 9.80879 2.625C8.93677 3.80473 8.51715 5.25827 8.62625 6.72124C8.73535 8.18421 9.36592 9.55943 10.4033 10.5968C11.4406 11.6341 12.8158 12.2647 14.2788 12.3738C15.7418 12.4829 17.1953 12.0633 18.375 11.1912Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span class="opacity-0">
                                                    Rajdhani Night
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #CA9720;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-2 box">
                                    <div class="content  pb-lg-5 pb-4  purple-liner">
                                        <div style="   box-shadow: 0px 0px 8px #572AA4; background-image: url('{{ asset('assets/img/hero/Rectangle 25 (6).png') }}');background-size: cover;background-position: center;"
                                            class="hero-img">

                                        </div>
                                        <div class="text-white  mt-lg-5 mt-4 d-flex align-items-center">
                                            <button class="btn-name py-lg-3 py-2  border-0 text-white  rounded-pill"
                                                style="background-color: #572AA4;"><svg class="me-2" width="30" height="30"
                                                    viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.49992 4.74992V9.49992L12.6666 11.0833M17.4166 9.49992C17.4166 13.8722 13.8722 17.4166 9.49992 17.4166C5.12766 17.4166 1.58325 13.8722 1.58325 9.49992C1.58325 5.12766 5.12766 1.58325 9.49992 1.58325C13.8722 1.58325 17.4166 5.12766 17.4166 9.49992Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span class="opacity-0">
                                                    Time Bazar
                                                </span>
                                            </button>
                                            <button class="btn-arrow rounded-circle border-0  fs-3 text-white"
                                                style="background-color: #572AA4;"><i
                                                    class="fa-solid fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <P class="fs-5 mt-3">AI-powered predictions with Pattern Analysis, Hot/Cold Strategy, Final
                            Number &
                            Tomorrow Simulation</P>
                    </div>



                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="row position-relative">
                <div class="col-xxxl-11 mx-auto border-caruv  text-center text-white py-lg-5 pt-3 "
                    style="background-image: url('{{ asset('assets/img/svg/Rectangle 23.png') }}');background-size: 100% 100%;">

                    <h1 class="display-6 fw-bold px-4 pb-3">Enter Closing Number for Kalyan</h1>
                    <div class="d-flex flex-column flex-lg-row align-items-center justify-content-around  "
                        style="line-height: 0;">
                        <div class="arrow left-arrow">
                            <i class="fa-solid fa-play"></i>
                        </div>
                        <h1 class="result">72</h1>
                        <div class="arrow right-arrow">
                            <i class="fa-solid fa-play"></i>
                        </div>
                    </div>
                    <div class="row justify-content-between  px-lg-5 px-3 pt-lg-0 pt-4 gap-4  pb-5 ">
                        <div class="col-lg-2">
                            <div class="btn-wrapper1 w-100">
                                <div class="blank"></div>
                                <button class="btn1 w-100 py-3 fs-4 text-gradient">Predict</button>
                            </div>
                        </div>
                        <div class="col-lg-4 pb-lg-5 ">
                            <div class="btn-wrapper2 w-100">
                                <div class="blank2"></div>
                                <div class="blank3"></div>
                                <button type="button" class="btn1 py-3 fs-4 text-gradient2  w-100">
                                    <svg width="28" height="29" viewBox="0 0 28 29" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0 13.9076C1.7486 13.5431 3.568 13.1801 5.37843 12.7767C5.95563 12.648 6.50717 12.4054 7.07355 12.2251C8.7764 11.6835 9.60618 10.3887 10.1212 8.78202C10.7334 6.87204 11.1068 4.91444 11.3944 2.93614C11.4203 2.75868 11.4506 2.58184 11.5805 2.39758C11.6343 2.74353 11.6896 3.08886 11.7422 3.43512C12.0433 5.42765 12.4461 7.39328 13.1247 9.30017C13.6472 10.7677 14.6003 11.736 16.0707 12.2653C18.2527 13.0512 20.5136 13.4556 22.7949 13.7854C22.9074 13.8018 23.02 13.8157 23.1343 13.8936C22.2962 14.0297 21.4491 14.1252 20.6218 14.3107C19.2402 14.6202 17.8675 14.9717 16.4983 15.3334C14.5972 15.8355 13.4935 17.1058 12.9306 18.9639C12.3271 20.9558 11.9147 22.9804 11.6398 25.0385C11.6265 25.1377 11.5993 25.2351 11.4818 25.3387C11.3885 24.7504 11.3325 24.1534 11.1949 23.5759C10.7822 21.8437 10.3797 20.1071 9.89215 18.3956C9.48035 16.9494 8.48115 16.0336 7.05933 15.5115C4.96849 14.7435 2.80129 14.3413 0.613371 14.009C0.377483 13.9728 0.142522 13.9311 0 13.9076Z"
                                            fill="url(#paint0_linear_641_432)" />
                                        <path
                                            d="M27.5034 21.9636C26.3357 22.2585 25.1695 22.5359 24.0139 22.8506C23.1514 23.0852 22.5491 23.6454 22.3188 24.5138C22.0186 25.6457 21.7778 26.7933 21.5116 27.9341C21.497 27.9965 21.4838 28.0593 21.4188 28.1223C21.2847 27.4153 21.1755 26.7024 21.0089 26.0031C20.8716 25.4271 20.6818 24.8623 20.4867 24.3024C20.2657 23.6683 19.8437 23.1761 19.1947 22.9925C18.0159 22.6589 16.8195 22.3884 15.6298 22.0938C15.5507 22.0743 15.4672 22.0721 15.3683 21.9815C15.5133 21.9488 15.6589 21.9178 15.8036 21.8832C16.8495 21.6331 17.9025 21.4087 18.9388 21.123C19.7512 20.8992 20.3192 20.3532 20.5489 19.5336C20.8868 18.3279 21.1811 17.1101 21.4822 15.944C21.57 16.4207 21.6516 16.9818 21.7799 17.5321C21.9302 18.1764 22.1086 18.8148 22.2975 19.4489C22.5686 20.3591 23.1906 20.9394 24.0943 21.1796C25.0802 21.4417 26.0803 21.651 27.0749 21.8814C27.2295 21.9172 27.3868 21.9413 27.5034 21.9636Z"
                                            fill="url(#paint1_linear_641_432)" />
                                        <path
                                            d="M6.31395 8.19054C6.15752 7.5243 6.0051 6.90691 5.86814 6.28581C5.66348 5.3571 5.10978 4.78516 4.17735 4.57648C3.52843 4.43117 2.8826 4.27319 2.22656 4.11861C2.98709 3.93003 3.73402 3.75937 4.47229 3.5578C5.14162 3.37509 5.58248 2.93701 5.76117 2.25964C5.95471 1.52601 6.13618 0.788973 6.33652 0C6.46265 0.593585 6.59374 1.1408 6.69329 1.69357C6.89795 2.82818 7.5444 3.51452 8.6852 3.73155C9.25343 3.83975 9.81795 3.96651 10.41 4.14149C10.1908 4.18446 9.96944 4.21785 9.75334 4.27257C9.178 4.41819 8.60111 4.5604 8.03164 4.72796C7.44454 4.90078 7.0652 5.30887 6.90197 5.88978C6.6936 6.63393 6.51768 7.38735 6.31395 8.19054Z"
                                            fill="url(#paint2_linear_641_432)" />
                                        <defs>
                                            <linearGradient id="paint0_linear_641_432" x1="7.5" y1="8.50012" x2="13.5"
                                                y2="24.0001" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#C926FF" />
                                                <stop offset="1" stop-color="#1728FF" />
                                            </linearGradient>
                                            <linearGradient id="paint1_linear_641_432" x1="18.9999" y1="18.5001"
                                                x2="21.9999" y2="27.0001" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#C926FF" />
                                                <stop offset="1" stop-color="#F8BD17" />
                                            </linearGradient>
                                            <linearGradient id="paint2_linear_641_432" x1="6.31828" y1="0" x2="6.31828"
                                                y2="8.19054" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#F7B91C" />
                                                <stop offset="1" stop-color="#C926FF" />
                                            </linearGradient>
                                        </defs>
                                    </svg>

                                    AI Prediction & Insights
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <button class="clearai w-100 py-3 fs-4">Clear</button>
                        </div>
                    </div>

                </div>
                <img src="{{ asset('assets/img/border/Rectangle 18.png') }}" class="pt-4 col-xxxl-11 mx-auto" alt="">

            </div>
        </div>


    </section>

    <section class="py-5 position-sticky top-0 z-1 bg-dark">
        <div class="container">
            <div class="row ">
                <div class="col-12">
                    <h1 class="display-6 fw-bold px-4 pb-3 text-white text-center">Kalyan Predictions</h1>
                </div>
                <div class="col-lg-12 d-flex gap-3 pt-3 overflow-auto text-white fs-4 justify-content-between">
                    <div class="tabs active rounded-pill px-5 py-3">Basic</div>
                    <div class="tabs rounded-pill px-5 py-3">Pattern</div>
                    <div class="tabs rounded-pill px-5 py-3">Hot/Cold</div>
                    <div class="tabs rounded-pill px-5 py-3">Final</div>
                    <div class="tabs rounded-pill px-5 py-3">Tomorrow</div>
                </div>
            </div>

        </div>
    </section>

    <section>
        <div class="container">
            <div class="row px-lg-0 px-3 tabviews active pt-5 row-gap-5">
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #0043FF;border: 2px solid #0043ff; box-shadow: 0 4px 4px #0043ff;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #0043FF;">

                                <p class="text-skew fs-3">pair</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                72
                            </h1>
                            <p class="fs-4">Pair Result</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box2 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #00FFC3;border: 2px solid #00FFC3; box-shadow: 0 4px 4px #00FFC3;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #00FFC3;">

                                <p class="text-skew text-black fs-3">Single</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                2
                            </h1>
                            <p class="fs-4">Single Result</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box3 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FF0040;border: 2px solid #FF0040; box-shadow: 0 4px 4px #FFF0040;">

                        <div class="card-content position-relative rounded-4 py-5  text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50  pe-5 py-1  result-text"
                                style="background-color: #FF0040;">

                                <p class="text-skew fs-3">Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                729
                            </h1>
                            <p class="fs-4">Panna Result</p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row px-lg-0 px-3 tabviews  pt-5 gap-lg-0 gap-5">
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #AE00FF;border: 2px solid #AE00FF; box-shadow: 0 4px 4px #AE00FF;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #AE00FF;">

                                <p class="text-skew fs-3">Open Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                304
                            </h1>
                            <p class="fs-4">Sum: 7 - Final: 7</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box2 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FF3C00;border: 2px solid #FF3C00; box-shadow: 0 4px 4px #FF3C00;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #FF3C00;">

                                <p class="text-skew fs-3">Jodi</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                77
                            </h1>
                            <p class="fs-4">Open-Close Combination</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box3 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #0095FF;border: 2px solid #0095FF; box-shadow: 0 4px 4px #0095FF;">

                        <div class="card-content position-relative rounded-4 py-5  text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50  pe-5 py-1  result-text"
                                style="background-color: #0095FF;">

                                <p class="text-skew fs-3">Close Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                634
                            </h1>
                            <p class="fs-4">Sum: 13 - Final:3</p>
                        </div>
                    </div>

                </div>

                <div class="col-12 text-center mb-5 py-5 rounded-5" style="background-color: #0A0A45;">
                    <div class="text-white d-flex  align-items-center justify-content-center mb-4">
                        <h2 class="fw-normal">
                            <svg width="29" height="19" viewBox="0 0 29 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M25.9914 5.64448C25.9192 5.74914 25.8597 5.86682 25.7731 5.95657C22.9018 8.93382 20.0281 11.9087 17.1541 14.8832C16.3447 15.721 15.5702 15.7239 14.7671 14.8917C13.3269 13.3994 11.8875 11.9063 10.4499 10.4115C10.3626 10.3207 10.2934 10.2114 10.0672 10.0404C10.0083 10.1554 9.9721 10.2937 9.88716 10.382C7.45878 12.9063 5.02344 15.4234 2.59506 17.9476C2.18095 18.3781 1.70828 18.6005 1.12516 18.4561C0.0255121 18.1838 -0.373233 16.8095 0.405511 15.9602C0.950849 15.3654 1.52335 14.7973 2.08401 14.2176C4.38271 11.8407 6.68132 9.46384 8.98032 7.08728C9.76051 6.28075 10.5555 6.28269 11.3409 7.09593C12.7897 8.59591 14.2377 10.0966 15.6822 11.6009C15.769 11.6913 15.822 11.8165 15.8825 11.9122C18.6208 9.08086 21.2871 6.32392 23.994 3.52505C23.8592 3.51808 23.7462 3.50735 23.6332 3.50717C22.5458 3.50576 21.4582 3.51728 20.371 3.50285C19.3163 3.48885 18.6233 2.53987 18.9246 1.54993C19.1062 0.953074 19.6296 0.511823 20.2392 0.509174C22.6972 0.49858 25.1553 0.494739 27.6132 0.510984C28.3629 0.515928 28.9832 1.15569 28.9881 1.93101C29.0039 4.48401 29.0043 7.03723 28.9873 9.59018C28.982 10.3825 28.3328 10.9835 27.5641 10.9873C26.7785 10.9912 26.1351 10.3853 26.1201 9.57464C26.0986 8.41558 26.1122 7.25587 26.1109 6.09641C26.1108 5.971 26.1109 5.84564 26.1109 5.72023C26.071 5.69498 26.0312 5.66973 25.9914 5.64448Z"
                                    fill="#00FFC3" />
                            </svg>


                            Pattern: Double Digit Jodi + Low Range
                        </h2>
                    </div>
                    <div> <span class="text-white rounded-pill py-2 px-4" style="background-color: #080316">Confidence:
                            85%</span></div>

                </div>
            </div>
            <div class="row px-lg-0 px-3 tabviews pt-5 gap-lg-0 gap-5">
                <div class="col-lg-6 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #7E15FF;border: 2px solid #7E15FF; box-shadow: 0 4px 4px #7E15FF;">
                        <h1 class="text-white text-end pe-5 pt-4">Hot Strategy</h1>
                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #7E15FF;">

                                <p class="text-skew fs-6">Cold Numbers: [2, 7, 0]</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                304
                            </h1>
                            <p class="fs-4">Sum: 7 - Final: 7</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-6 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FF9500;border: 2px solid #FF9500; box-shadow: 0 4px 4px #FF9500;">
                        <h1 class="text-white text-end pe-5 pt-4">Cold Strategy</h1>
                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #FF9500;">

                                <p class="text-skew fs-6">Cold Numbers: [6, 8, 9]</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                304
                            </h1>
                            <p class="fs-4">Sum: 7 - Final: 7</p>
                        </div>
                    </div>

                </div>
                <div class="col-12 text-center mb-5 py-5 rounded-5" style="background-color: #450A20;">
                    <div class="text-white d-flex  align-items-center justify-content-center mb-4">
                        <h2 class="fw-normal">
                            <svg width="31" height="19" viewBox="0 0 31 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M2 10.1923H6.46255C6.85553 10.1923 7.21209 9.96213 7.37387 9.60399L10.4766 2.73561C10.8456 1.91875 12.0201 1.96249 12.3273 2.80453L17.2812 16.3819C17.5785 17.1966 18.701 17.2725 19.1053 16.5053L22.1511 10.7261C22.3241 10.3978 22.6647 10.1923 23.0358 10.1923H29"
                                    stroke="#FF156C" stroke-width="3" stroke-linecap="round" />
                            </svg>



                            Strategy: Hot Numbers Strategy
                        </h2>
                    </div>
                    <div> <span class="text-white rounded-pill py-2 px-4" style="background-color: #2C0614">Confidence:
                            75%</span></div>

                </div>
            </div>
            <div class="row px-lg-0 px-3 tabviews  pt-5 gap-lg-0 gap-5">
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #1810FF;border: 2px solid #1810FF; box-shadow: 0 4px 4px #1810FF;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #1810FF;">

                                <p class="text-skew fs-3">Final Pair</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                70
                            </h1>
                            <p class="fs-4">Multi-Method Calculation</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box2 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FFF600;border: 2px solid #FFF600; box-shadow: 0 4px 4px #FFF600;">

                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #FFF600;">

                                <p class="text-skew text-black fs-3">Final Single</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                0
                            </h1>
                            <p class="fs-4">Primary Final Digit</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 pb-lg-5">
                    <div class="card-box3 rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FF1500;border: 2px solid #FF1500; box-shadow: 0 4px 4px #FF1500;">

                        <div class="card-content position-relative rounded-4 py-5  text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50  pe-5 py-1  result-text"
                                style="background-color: #FF1500;">

                                <p class="text-skew fs-3">Final Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                720
                            </h1>
                            <p class="fs-4">Final Number Strategy</p>
                        </div>
                    </div>

                </div>

                <div class="col-12 text-center mb-5 py-5 rounded-5" style="background-color: #290A45;">
                    <div class="text-white d-flex  align-items-center justify-content-center mb-4">
                        <h2 class="fw-normal">
                            <svg width="29" height="19" viewBox="0 0 29 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M25.9914 5.64448C25.9192 5.74914 25.8597 5.86682 25.7731 5.95657C22.9018 8.93382 20.0281 11.9087 17.1541 14.8832C16.3447 15.721 15.5702 15.7239 14.7671 14.8917C13.3269 13.3994 11.8875 11.9063 10.4499 10.4115C10.3626 10.3207 10.2934 10.2114 10.0672 10.0404C10.0083 10.1554 9.9721 10.2937 9.88716 10.382C7.45878 12.9063 5.02344 15.4234 2.59506 17.9476C2.18095 18.3781 1.70828 18.6005 1.12516 18.4561C0.0255121 18.1838 -0.373233 16.8095 0.405511 15.9602C0.950849 15.3654 1.52335 14.7973 2.08401 14.2176C4.38271 11.8407 6.68132 9.46384 8.98032 7.08728C9.76051 6.28075 10.5555 6.28269 11.3409 7.09593C12.7897 8.59591 14.2377 10.0966 15.6822 11.6009C15.769 11.6913 15.822 11.8165 15.8825 11.9122C18.6208 9.08086 21.2871 6.32392 23.994 3.52505C23.8592 3.51808 23.7462 3.50735 23.6332 3.50717C22.5458 3.50576 21.4582 3.51728 20.371 3.50285C19.3163 3.48885 18.6233 2.53987 18.9246 1.54993C19.1062 0.953074 19.6296 0.511823 20.2392 0.509174C22.6972 0.49858 25.1553 0.494739 27.6132 0.510984C28.3629 0.515928 28.9832 1.15569 28.9881 1.93101C29.0039 4.48401 29.0043 7.03723 28.9873 9.59018C28.982 10.3825 28.3328 10.9835 27.5641 10.9873C26.7785 10.9912 26.1351 10.3853 26.1201 9.57464C26.0986 8.41558 26.1122 7.25587 26.1109 6.09641C26.1108 5.971 26.1109 5.84564 26.1109 5.72023C26.071 5.69498 26.0312 5.66973 25.9914 5.64448Z"
                                    fill="#9219FF" />
                            </svg>



                            Final Digit: 0
                        </h2>
                    </div>
                    <div> <span class="text-white rounded-pill py-2 px-4" style="background-color: #1D0632">Confidence:
                            85%</span>
                        <span class="text-white rounded-pill py-2 px-4" style="background-color: #1D0632">Alternatives: [1,
                            9, 2]</span>
                    </div>

                </div>
            </div>
            <div class="row px-lg-0 px-3 tabviews  pt-5 gap-lg-0 gap-5">
                <div class="col-lg-6 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #7E15FF;border: 2px solid #7E15FF; box-shadow: 0 4px 4px #7E15FF;">
                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #7E15FF;">

                                <p class="text-skew fs-3">Predicted Open Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                502
                            </h1>
                            <p class="fs-4 mb-0">Digits: 5 (odd), 0 (even), 2 (even)</p>
                            <p class="fs-4">Sum: 7 - Open Total: 7</p>
                        </div>
                    </div>

                </div>
                <div class="col-lg-6 pb-lg-5">
                    <div class="card-box rounded-5  overflow-hidden  d-flex flex-column min-h"
                        style="background-color: #FF9500;border: 2px solid #FF9500; box-shadow: 0 4px 4px #FF9500;">
                        <div class="card-content position-relative rounded-4 py-5 text-center text-white h-75 d-flex flex-column align-items-center justify-content-center mt-auto w-100"
                            style="background-color: rgb(var(--bs-dark-rgb))">
                            <div class="card-header1 position-absolute top-0 w-50 pe-5 py-1  result-text"
                                style="background-color: #FF9500;">

                                <p class="text-skew fs-3">Predicted Close Panna</p>
                            </div>
                            <h1 class="display-1 fw-bold ">
                                476
                            </h1>
                            <p class="fs-4 mb-0">Digits: 4 (odd), 7 (even), 6 (even)</p>
                            <p class="fs-4">Sum: 17 - Close Total: 7</p>
                        </div>
                    </div>

                </div>
                <div class="col-12 text-center mb-5 py-5 rounded-5" style="background-color: #450A20;">
                    <div class="text-white d-flex  align-items-center justify-content-center mb-4">
                        <h2 class="fw-normal">
                            <svg width="31" height="19" viewBox="0 0 31 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M2 10.1923H6.46255C6.85553 10.1923 7.21209 9.96213 7.37387 9.60399L10.4766 2.73561C10.8456 1.91875 12.0201 1.96249 12.3273 2.80453L17.2812 16.3819C17.5785 17.1966 18.701 17.2725 19.1053 16.5053L22.1511 10.7261C22.3241 10.3978 22.6647 10.1923 23.0358 10.1923H29"
                                    stroke="#FF156C" stroke-width="3" stroke-linecap="round" />
                            </svg>



                            Final Simulation Result
                        </h2>
                    </div>
                    <div class="text-white col-10 mx-auto py-3 rounded-4 d-flex border align-items-center justify-content-center mb-4">
                        <h1 class="display-5 fw-bold ">502-7 - 476-7</h1>
                    </div>
                    <div> <span class="text-white rounded-pill py-2 px-4" style="background-color: #2C0614">Confidence:
                            75%</span>
                        <span class="text-white rounded-pill py-2 px-4" style="background-color: #2C0614">Educational
                            Simulation</span>
                    </div>
                    <div class="mt-3"> <span class="text-white">Show Tomorrow Analysis</span>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="container">
            <div class="row px-lg-0 px-3">
                <div class=" rounded-5 overflow-hidden p-lg-5" style="background-color: #0D0A1D;">
                    <div class="d-flex flex-column  flex-lg-row  justify-content-lg-between align-items-center text-white">
                        <h1 class="display-5 py-lg-4 py-3 mb-0 fw-medium">Prediction History</h1>
                        <div class=" d-flex">
                            <button class="h-100 px-lg-3 py-lg-3 py-1 px-2  fs-5 allgame border rounded-3">
                                All Games <i class="fa-solid fa-chevron-up ms-lg-4"></i>
                            </button>
                            <button class="h-100 py-lg-3 py-1 px-2 ms-3 ms-lg-4 fs-5 clearfix border rounded-3">
                                Clear <i class="fa-regular fa-trash-can ms-lg-4"></i>
                            </button>
                        </div>

                    </div>

                    <div class="text-white d-lg-flex d-none justify-content-between bg-dark mt-lg-3 my-3 fs-5 px-4 rounded-lg-pill shadow py-4"
                        style="background-color: #080316;">
                        <div class="d-lg-flex gap-3 ">
                            <svg class="me-2" width="30" height="30" viewBox="0 0 24 25" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 20.5H19M2 4.5L5 16.5H19L22 4.5L16 11.5L12 4.5L8 11.5L2 4.5Z" stroke="white"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <button class="px-4 rounded-pill border-0 text-white"
                                style="background-color: #EAB308;">72</button>
                            <span>Kalyan</span>
                            <span>Pair: 72</span>
                            <span>Single: 2</span>
                            <span>Panna: 729</span>
                        </div>
                        <span>
                            <svg class="me-2" width="30" height="30" viewBox="0 0 19 19" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.49992 4.74992V9.49992L12.6666 11.0833M17.4166 9.49992C17.4166 13.8722 13.8722 17.4166 9.49992 17.4166C5.12766 17.4166 1.58325 13.8722 1.58325 9.49992C1.58325 5.12766 5.12766 1.58325 9.49992 1.58325C13.8722 1.58325 17.4166 5.12766 17.4166 9.49992Z"
                                    stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            21/06/2025, 13:23:16
                        </span>
                    </div>

                    <div class="slide">
                        <div class="mainbox  d-flex d-lg-none ">
                            <div class="col-12 px-2">
                                <div class="text-white  flex-shrink-0 d-lg-none d-flex justify-content-between bg-dark mt-lg-3 my-3 fs-lg-5 small rounded-lg-pill shadow p-lg-4 p-3"
                                    style="background-color: #080316;">
                                    <div class="d-lg-flex gap-3 ">
                                        <div class="d-flex  align-items-center justify-content-between">
                                            <div>
                                                <svg class="me-lg-2 me-1" width="30" height="30" viewBox="0 0 24 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M5 20.5H19M2 4.5L5 16.5H19L22 4.5L16 11.5L12 4.5L8 11.5L2 4.5Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span>Kalyan</span>
                                            </div>
                                            <span class="d-lg-none text-end">
                                                <svg class="me-1" width="20" height="20" viewBox="0 0 19 19" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.49992 4.74992V9.49992L12.6666 11.0833M17.4166 9.49992C17.4166 13.8722 13.8722 17.4166 9.49992 17.4166C5.12766 17.4166 1.58325 13.8722 1.58325 9.49992C1.58325 5.12766 5.12766 1.58325 9.49992 1.58325C13.8722 1.58325 17.4166 5.12766 17.4166 9.49992Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                21/06/2025, 13:23:16</span>
                                        </div>
                                        <div class="d-flex gap-3 mt-2 mt-lg-0 align-items-center justify-content-between">
                                            <button class=" d-lg-none  px-lg-4 px-3 rounded-pill border-0 text-white"
                                                style="background-color: #EAB308;">72</button>
                                            <span>Pair: 72</span>
                                            <span>Single: 2</span>
                                            <span>Panna: 729</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 px-2">
                                <div class="text-white  flex-shrink-0 d-lg-none d-flex justify-content-between bg-dark mt-lg-3 my-3 fs-lg-5 small rounded-lg-pill shadow p-lg-4 p-3"
                                    style="background-color: #080316;">
                                    <div class="d-lg-flex gap-3 ">
                                        <div class="d-flex  align-items-center justify-content-between">
                                            <div>
                                                <svg class="me-lg-2 me-1" width="30" height="30" viewBox="0 0 24 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M5 20.5H19M2 4.5L5 16.5H19L22 4.5L16 11.5L12 4.5L8 11.5L2 4.5Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span>Kalyan</span>
                                            </div>
                                            <span class="d-lg-none text-end">
                                                <svg class="me-1" width="20" height="20" viewBox="0 0 19 19" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.49992 4.74992V9.49992L12.6666 11.0833M17.4166 9.49992C17.4166 13.8722 13.8722 17.4166 9.49992 17.4166C5.12766 17.4166 1.58325 13.8722 1.58325 9.49992C1.58325 5.12766 5.12766 1.58325 9.49992 1.58325C13.8722 1.58325 17.4166 5.12766 17.4166 9.49992Z"
                                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                21/06/2025, 13:23:16</span>
                                        </div>
                                        <div class="d-flex gap-3 mt-2 mt-lg-0 align-items-center justify-content-between">
                                            <button class=" d-lg-none  px-lg-4 px-3 rounded-pill border-0 text-white"
                                                style="background-color: #EAB308;">72</button>
                                            <span>Pair: 72</span>
                                            <span>Single: 2</span>
                                            <span>Panna: 729</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection