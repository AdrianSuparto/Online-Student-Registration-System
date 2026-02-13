<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Penerimaan Mahasiswa Baru - UNR</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('landing/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('landing/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('landing/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('landing/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('landing/assets/css/main.css') }}" rel="stylesheet">

</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <img src="{{ asset('landing/assets/img/UNR.png') }}" alt="" class="w-180 h-auto">

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="" class="active">Home<br></a></li>
                    <li><a href="#">Jalur Penerimaan</a></li>
                    <li><a href="#">Informasi Pendaftaran</a></li>
                    <li><a href="#">Biaya Kuliah</a></li>
                    <li><a href="#">Virtual Campus Tour</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="flex space-x-4">
                <a class="btn-getstarted" href="{{ route('register') }}">Daftar</a>
                <a href="{{ route('login') }}" class="px-4 py-2">
                    Login
                </a>
            </div>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <img src="{{ asset('landing/assets/img/hero-bg-abstract.jpg') }}" alt="" data-aos="fade-in"
                class="">

            <div class="container">
                <div class="row justify-content-center" data-aos="zoom-out">
                    <div class="col-xl-7 col-lg-9 text-center">
                        <h1>Penerimaan Mahasiswa Baru</h1>
                        <p>Selamat datang di portal resmi Penerimaan Mahasiswa Baru Universitas Nasional Raya. Daftarkan
                            dirimu dan raih masa depan gemilang bersama kami.</p>
                    </div>

                </div>
                {{-- <div class="text-center" data-aos="zoom-out" data-aos-delay="100">
                    <a href="#about" class="btn-get-started">Get Started</a>
                </div> --}}

                <div class="row gy-4 mt-5">
                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="100">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-easel"></i></div>
                            <h4 class="title"><a href="">Program Studi Unggulan</a></h4>
                            <p class="description">Tersedia berbagai jurusan terbaik yang dirancang sesuai kebutuhan
                                industri dan masa depan.</p>
                        </div>
                    </div><!--End Icon Box -->

                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="200">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-gem"></i></div>
                            <h4 class="title"><a href="">Beasiswa & Dukungan Finansial</a></h4>
                            <p class="description">Dapatkan berbagai jenis beasiswa untuk mendukung pendidikanmu tanpa
                                beban biaya berlebih.</p>
                        </div>
                    </div><!--End Icon Box -->

                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="300">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-geo-alt"></i></div>
                            <h4 class="title"><a href="">Kampus Strategis</a></h4>
                            <p class="description">Berlokasi di pusat kota yang mudah diakses dan mendukung pengalaman
                                belajar yang nyaman.</p>
                        </div>
                    </div><!--End Icon Box -->

                    <div class="col-md-6 col-lg-3" data-aos="zoom-out" data-aos-delay="400">
                        <div class="icon-box">
                            <div class="icon"><i class="bi bi-command"></i></div>
                            <h4 class="title"><a href="">Sistem Pendaftaran Mudah</a></h4>
                            <p class="description">Daftar secara online dengan proses cepat dan panduan lengkap dari
                                awal hingga akhir.</p>
                        </div>
                    </div><!--End Icon Box -->
                </div>

            </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Tentang Kami<br></h2>
                <p>Universitas Nasional Raya berkomitmen memberikan pendidikan unggul untuk mencetak generasi masa depan
                    yang kompeten dan berdaya saing global.</p>
            </div><!-- End Section Title -->

            <div class="container">
                <div class="row gy-4">

                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
                        <p>
                            Sebagai salah satu perguruan tinggi terkemuka, Universitas Nasional Raya menawarkan berbagai
                            program studi yang dirancang untuk menjawab tantangan zaman dan kebutuhan industri.
                        </p>
                        <ul>
                            <li><i class="bi bi-check2-circle"></i> <span>Kurikulum terkini yang berbasis kompetensi
                                    dan teknologi.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Tenaga pengajar profesional dan berpengalaman
                                    di bidangnya.</span></li>
                            <li><i class="bi bi-check2-circle"></i> <span>Fasilitas lengkap dan lingkungan belajar yang
                                    kondusif.</span></li>
                        </ul>
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <p>
                            Melalui portal ini, calon mahasiswa dapat mengakses seluruh informasi terkait pendaftaran,
                            program studi, beasiswa, dan kegiatan akademik lainnya. UNR hadir untuk menjadi mitra dalam
                            meraih masa depan yang gemilang.
                        </p>
                        <a href="#" class="read-more"><span>Selengkapnya</span><i
                                class="bi bi-arrow-right"></i></a>
                    </div>

                </div>
            </div>

        </section><!-- /About Section -->


        <!-- Stats Section -->
        <section id="stats" class="stats section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item text-center w-100 h-100">
                            <span data-purecounter-start="0" data-purecounter-end="5000"
                                data-purecounter-duration="1" class="purecounter"></span>
                            <p>Pendaftar Tahun Ini</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item text-center w-100 h-100">
                            <span data-purecounter-start="0" data-purecounter-end="35" data-purecounter-duration="1"
                                class="purecounter"></span>
                            <p>Program Studi</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item text-center w-100 h-100">
                            <span data-purecounter-start="0" data-purecounter-end="120" data-purecounter-duration="1"
                                class="purecounter"></span>
                            <p>Dosen & Pengajar</p>
                        </div>
                    </div><!-- End Stats Item -->

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item text-center w-100 h-100">
                            <span data-purecounter-start="0" data-purecounter-end="8000"
                                data-purecounter-duration="1" class="purecounter"></span>
                            <p>Alumni Aktif</p>
                        </div>
                    </div><!-- End Stats Item -->

                </div>

            </div>

        </section><!-- /Stats Section -->


        <!-- About Alt Section -->
        <section id="about-alt" class="about-alt section">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
                        <img src="{{ asset('landing/assets/img/about.jpg') }}" class="img-fluid" alt="">
                        <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8"
                            class="glightbox pulsating-play-btn"></a>
                    </div>

                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                        <h3>Universitas Nasional Raya, Tempat Dimulainya Masa Depan Gemilang Anda</h3>

                        <p class="fst-italic">
                            Kami percaya bahwa pendidikan adalah kunci untuk membentuk generasi yang tangguh, mandiri,
                            dan berdaya saing global.
                            Melalui sistem penerimaan mahasiswa baru yang transparan dan modern, kami membuka peluang
                            bagi siapa pun yang ingin tumbuh bersama UNR.
                        </p>

                        <ul>
                            <li><i class="bi bi-check2-all"></i> <span>Lebih dari 30 program studi unggulan yang
                                    relevan dengan kebutuhan industri saat ini.</span></li>
                            <li><i class="bi bi-check2-all"></i> <span>Dosen profesional, kurikulum berbasis teknologi,
                                    dan pendekatan pembelajaran aktif.</span></li>
                            <li><i class="bi bi-check2-all"></i> <span>Fasilitas modern, beasiswa beragam, serta sistem
                                    digital yang memudahkan proses pendaftaran dan pembelajaran.</span></li>
                        </ul>

                        <p>
                            UNR berkomitmen untuk menciptakan lingkungan akademik yang mendukung pengembangan karakter,
                            keterampilan, dan inovasi. Bersama kami, Anda tidak hanya belajar — Anda berkembang menjadi
                            pemimpin masa depan.
                        </p>
                    </div>
                </div>
            </div>
        </section><!-- /About Alt Section -->


        {{-- <!-- Clients Section -->
        <section id="clients" class="clients section light-background">

            <div class="container" data-aos="fade-up">

                <div class="row gy-4">

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-1.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-2.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-3.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-4.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-5.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="{{ asset('landing/assets/img/clients/client-6.png') }}" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                </div>

            </div>

        </section><!-- /Clients Section --> --}}

        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Testimonials</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="swiper init-swiper" data-speed="600" data-delay="5000"
                    data-breakpoints="{ &quot;320&quot;: { &quot;slidesPerView&quot;: 1, &quot;spaceBetween&quot;: 40 }, &quot;1200&quot;: { &quot;slidesPerView&quot;: 3, &quot;spaceBetween&quot;: 40 } }">
                    <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                }
              }
            }
          </script>
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Saya bangga menjadi alumni UNR. Ilmu dan pengalaman yang saya dapatkan di
                                        kampus sangat membantu dalam karier profesional saya saat ini.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                                <img src="{{ asset('landing/assets/img/testimonials/testimonials-4.jpg') }}"
                                    class="testimonial-img" alt="">
                                <h3>Aditya Pratama</h3>
                                <h4>Alumni & Software Engineer</h4>
                            </div>
                        </div>


                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Menjadi mahasiswa UNR adalah keputusan terbaik saya. Fasilitas kampus sangat
                                        lengkap dan dosennya sangat membimbing dalam proses belajar.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                                <img src="{{ asset('landing/assets/img/testimonials/testimonials-2.jpg') }}"
                                    class="testimonial-img" alt="">
                                <h3>Farhan Nugraha</h3>
                                <h4>Mahasiswa Teknik Informatika</h4>
                            </div>
                        </div>


                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>UNR tidak hanya memberi ilmu, tapi juga membentuk karakter dan kepemimpinan.
                                        Banyak organisasi dan kegiatan positif untuk mahasiswa.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                                <img src="{{ asset('landing/assets/img/testimonials/testimonials-5.jpg') }}"
                                    class="testimonial-img" alt="">
                                <h3>Nabila Sari</h3>
                                <h4>Ketua BEM UNR</h4>
                            </div>
                        </div>



                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Anak saya kini menempuh pendidikan di UNR. Saya sangat terkesan dengan
                                        pendekatan pembelajaran dan layanan akademik yang profesional.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                                <img src="{{ asset('landing/assets/img/testimonials/testimonials-3.jpg') }}"
                                    class="testimonial-img" alt="">
                                <h3>Yuliani</h3>
                                <h4>Orang Tua Mahasiswa</h4>
                            </div>
                        </div>


                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>Saya bangga menjadi alumni UNR. Ilmu dan pengalaman yang saya dapatkan di
                                        kampus sangat membantu dalam karier profesional saya saat ini.</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                                <img src="{{ asset('landing/assets/img/testimonials/testimonials-4.jpg') }}"
                                    class="testimonial-img" alt="">
                                <h3>Aditya Pratama</h3>
                                <h4>Alumni & Software Engineer</h4>
                            </div>
                        </div>


                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>

        </section><!-- /Testimonials Section -->

        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section accent-background">
            <div class="container">
                <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                    <div class="col-xl-10">
                        <div class="text-center">
                            <h3>Daftarkan Dirimu Sekarang!</h3>
                            <p>
                                Raih masa depan gemilang bersama Universitas Nasional Raya. Pendaftaran mahasiswa baru
                                tahun akademik 2025/2026 telah dibuka! Proses mudah, informasi lengkap, dan berbagai
                                program studi menanti kamu.
                            </p>
                            <a class="cta-btn" href="#pendaftaran">Mulai Pendaftaran</a>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Call To Action Section -->


        <!-- Faq Section -->
        <section id="faq" class="faq section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Pertanyaan yang Sering Diajukan</h2>
                <p>Temukan jawaban dari berbagai pertanyaan umum terkait Penerimaan Mahasiswa Baru Universitas Nasional
                    Raya.</p>
            </div>


            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

                        <div class="faq-container">

                            <div class="faq-item faq-active">
                                <h3>Bagaimana cara mendaftar sebagai mahasiswa baru di UNR?</h3>
                                <div class="faq-content">
                                    <p>Calon mahasiswa dapat mendaftar secara online melalui portal resmi pendaftaran
                                        kami. Isi formulir pendaftaran, unggah dokumen yang dibutuhkan, lalu ikuti
                                        instruksi pembayaran dan seleksi selanjutnya.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                            <div class="faq-item">
                                <h3>Apa saja jalur masuk yang tersedia di UNR?</h3>
                                <div class="faq-content">
                                    <p>UNR menyediakan beberapa jalur masuk seperti Jalur Prestasi, Jalur Reguler (Ujian
                                        Tulis), dan Jalur Beasiswa. Setiap jalur memiliki syarat dan jadwal yang
                                        berbeda.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                            <div class="faq-item">
                                <h3>Apakah tersedia program beasiswa bagi mahasiswa baru?</h3>
                                <div class="faq-content">
                                    <p>Ya, UNR menyediakan berbagai jenis beasiswa seperti Beasiswa Prestasi Akademik,
                                        Beasiswa KIP-Kuliah, dan Beasiswa Mitra. Informasi lengkap tersedia di bagian
                                        beasiswa portal ini.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                            <div class="faq-item">
                                <h3>Dokumen apa saja yang harus disiapkan untuk pendaftaran?</h3>
                                <div class="faq-content">
                                    <p>Dokumen yang dibutuhkan antara lain: fotokopi ijazah/SKL, rapor SMA/sederajat,
                                        pas foto, dan KTP/Kartu Pelajar. Beberapa jalur mungkin memerlukan tambahan
                                        seperti sertifikat prestasi atau surat rekomendasi.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                            <div class="faq-item">
                                <h3>Di mana lokasi kampus Universitas Nasional Raya?</h3>
                                <div class="faq-content">
                                    <p>Kampus utama UNR terletak di pusat kota, tepatnya di Jl. Pendidikan No. 123, Kota
                                        Edukasi Raya. Lokasi strategis dan mudah diakses dari berbagai daerah.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                            <div class="faq-item">
                                <h3>Bagaimana saya bisa mengetahui hasil seleksi pendaftaran?</h3>
                                <div class="faq-content">
                                    <p>Hasil seleksi akan diumumkan melalui akun pendaftaran masing-masing peserta dan
                                        juga di laman resmi pengumuman UNR sesuai jadwal yang telah ditentukan.</p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>

                        </div>


                    </div><!-- End Faq Column-->

                </div>

            </div>

        </section><!-- /Faq Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Kontak Kami</h2>
                <p>Butuh bantuan atau informasi lebih lanjut mengenai Penerimaan Mahasiswa Baru Universitas Nasional
                    Raya? Tim kami siap membantu Anda.</p>
            </div>
            <!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
                    <iframe style="border:0; width: 100%; height: 270px;"
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus"
                        frameborder="0" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div><!-- End Google Maps -->

                <div class="col-lg-4">
                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-geo-alt flex-shrink-0"></i>
                        <div>
                            <h3>Alamat</h3>
                            <p>Jl. Nasional Raya No. 10, Palembang, Sumatera Selatan 30123</p>
                        </div>
                    </div>

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-telephone flex-shrink-0"></i>
                        <div>
                            <h3>Telepon</h3>
                            <p>(0711) 123-4567</p>
                        </div>
                    </div>

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
                        <i class="bi bi-envelope flex-shrink-0"></i>
                        <div>
                            <h3>Email</h3>
                            <p>pmb@unr.ac.id</p>
                        </div>
                    </div>
                </div>


            </div>

        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer light-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12 footer-about">
                    <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                        <span class="sitename">UNR</span>
                    </a>
                    <p>Universitas Nasional Raya (UNR) berkomitmen untuk memberikan pendidikan tinggi berkualitas,
                        inovatif, dan relevan dengan kebutuhan masa depan. Mari bergabung bersama kami untuk membangun
                        masa depan yang gemilang.</p>
                    <div class="social-links d-flex mt-4">
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-6 footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="#hero">Beranda</a></li>
                        <li><a href="#about">Tentang</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#contact">Kontak</a></li>
                        <li><a href="#pendaftaran">Pendaftaran</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-6 footer-links">
                    <h4>Program Studi</h4>
                    <ul>
                        <li><a href="#">Teknik Informatika</a></li>
                        <li><a href="#">Manajemen</a></li>
                        <li><a href="#">Pendidikan Bahasa Inggris</a></li>
                        <li><a href="#">Hukum</a></li>
                        <li><a href="#">Keperawatan</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                    <h4>Hubungi Kami</h4>
                    <p>Jl. Nasional Raya No. 10</p>
                    <p>Palembang, Sumatera Selatan 30123</p>
                    <p>Indonesia</p>
                    <p class="mt-4"><strong>Telepon:</strong> <span>(0711) 123-4567</span></p>
                    <p><strong>Email:</strong> <span>pmb@unr.ac.id</span></p>
                </div>
            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>{{ now()->year }}</span> <strong class="px-1 sitename">Universitas Nasional Raya</strong>.
                Seluruh hak cipta dilindungi.</p>

        </div>

    </footer>


    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('landing/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('landing/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('landing/assets/js/main.js') }}"></script>

</body>

</html>
