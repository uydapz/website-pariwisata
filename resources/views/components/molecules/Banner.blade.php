<div id="my_slider" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6000">
    <div class="carousel-inner">
        @foreach ($banners as $b)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                <div class="d-flex align-items-center justify-content-center"
                    style="
                        background: url('{{ asset('storage/' . $b->images) }}') center center / cover no-repeat;
                        height: 100vh;
                        position: relative;
                    ">
                    
                    <!-- Overlay gelap -->
                    <div style="
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(0,0,0,0.7));
                        z-index: 1;">
                    </div>

                    <!-- Konten -->
                    <div class="container position-relative text-center text-white" style="z-index: 2;">
                        <div class="p-4 mx-auto" style="
                            background: rgba(255, 255, 255, 0.05);
                            backdrop-filter: blur(8px);
                            border-radius: 1.5rem;
                            max-width: 800px;
                            box-shadow: 0 0 30px rgba(0,0,0,0.2);
                        ">
                            <h1 class="display-4 fw-bold animate__animated animate__fadeInDown" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.8); color: #fff;">
                                {{ $b->title }}
                            </h1>
                            <p class="lead mt-3 animate__animated animate__fadeInUp" style="color:#fff; text-shadow: 1px 1px 6px rgba(0,0,0,0.6); font-size: 1.25rem;">
                                {{ $b->desc }}
                            </p>
                            <a href="{{ $b->link }}" class="btn btn-lg mt-4 animate__animated animate__fadeInUp"
                                style="
                                    padding: 0.75rem 2.5rem;
                                    font-weight: 600;
                                    background-color: #ffffff;
                                    color: #1f1f1f;
                                    border-radius: 50px;
                                    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
                                    transition: all 0.3s ease-in-out;
                                "
                                onmouseover="this.style.backgroundColor='#2460e5'; this.style.color='#fff';"
                                onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#1f1f1f';">
                                Mulai Petualangan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
