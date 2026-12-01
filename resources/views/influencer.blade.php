<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/influencer.css'])
</head>

<body>
    <section id="select_section">
        <div class="influencer_section">
            <div class="" id="influncer_body">
                <div class="influencer_header_section text-center">
                    <div class="influncer_header">
                        <div class="influncer_title">
                            <h1>Enorsia By Me</h1>
                        </div>
                        <div class="influncer_text">
                            <p>Highlight your fashion wins with <span style="font-weight: bold">@enorsia</span> and find
                                yourself featured in this spot</p>
                        </div>
                        <div class="influncer_upload">
                            {{-- <a href="mailto:customerservices@enorsia.com?subject = Share With Enorsia"
                                class="share-title text-center" id="add_photo">Add Your Photo</a> --}}
                            <a href="{{ url('/contact') }}" class="share-title text-center" id="add_photo">Add Your
                                Photo</a>
                        </div>
                    </div>
                </div>
                <div class="influencer_gallery_section">
                    <div class="gallery_menu">
                        <ul>
                            <li data-filter=".women">Women</li>
                            <li data-filter=".men">Men</li>
                            <li data-filter=".kids">Kids</li>
                            <li class="active" data-filter="all">All</li>
                        </ul>
                    </div>
                </div>
                <div class="img_mixer_section img-mixer">
                    <div class="gallery_items img-gallery">

                        <div class="gallery_item mix women">
                            <div class="opemInfModal" data-bs-toggle="modal" data-bs-target="#influOpenModal">

                                <div class="gallery_img">

                                    <div class="img_part">
                                        <img src="{{ asset('assets/images/one.jpg') }}" loading="lazy" width="369"
                                            height="400" class="image_skelaton" alt="Influencer" title="Influencer">

                                        {{-- Center Play Icon --}}
                                        <div class="gallery_play">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10" fill="none"
                                                    stroke="#fff" stroke-width="1.5" />
                                                <path d="M10 8L16 12L10 16V8Z" fill="#fff" />
                                            </svg>
                                        </div>

                                        {{-- Bottom Right Icons --}}
                                        <div class="gallery_cart">

                                            {{-- Eye Icon --}}
                                            <div class="gallery_eye">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                                    viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                    stroke-width="1.5">
                                                    <path d="M2 12s3.6-7 10-7s10 7 10 7s-3.6 7-10 7S2 12 2 12Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </div>

                                            {{-- Instagram Icon --}}
                                            <div class="gallery_instagram_icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                    viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                    stroke-width="1.5">
                                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                                    <circle cx="12" cy="12" r="4" />
                                                    <circle cx="17.5" cy="6.5" r="1" fill="#fff" />
                                                </svg>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="gallery_item mix men">
                            <div class="opemInfModal" data-bs-toggle="modal" data-bs-target="#influOpenModal">

                                <div class="gallery_img">

                                    <div class="img_part">
                                        <img src="{{ asset('assets/images/two.jpg') }}" loading="lazy" width="369"
                                            height="400" class="image_skelaton" alt="Influencer" title="Influencer">

                                        {{-- Center Play Icon --}}
                                        <div class="gallery_play">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60"
                                                viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10" fill="none"
                                                    stroke="#fff" stroke-width="1.5" />
                                                <path d="M10 8L16 12L10 16V8Z" fill="#fff" />
                                            </svg>
                                        </div>

                                        {{-- Bottom Right Icons --}}
                                        <div class="gallery_cart">

                                            {{-- Eye Icon --}}
                                            <div class="gallery_eye">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                                    viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                    stroke-width="1.5">
                                                    <path d="M2 12s3.6-7 10-7s10 7 10 7s-3.6 7-10 7S2 12 2 12Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </div>

                                            {{-- Instagram Icon --}}
                                            <div class="gallery_instagram_icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                                    viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                    stroke-width="1.5">
                                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                                    <circle cx="12" cy="12" r="4" />
                                                    <circle cx="17.5" cy="6.5" r="1" fill="#fff" />
                                                </svg>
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

        <div class="gallery_modal">

            <div class="modal fade" id="influOpenModal" tabindex="-1" aria-labelledby="influOpenModalLabel"
                aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered custom-modal-width">
                    <div class="modal-content">

                        <div class="modal-header index_inf_header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="gallery_modal_body">
                                <div class="gallery_modal_top">

                                    {{-- Influencer Image --}}
                                    <div class="modal_body_img">
                                        <video src="{{ asset('assets/videos/Katrina Video 2.mp4') }}" loading="lazy"
                                            width="369" height="400" alt="Lucy" controls>
                                        </video>
                                    </div>

                                    {{-- Influencer Details --}}
                                    <div class="modal_body_text">

                                        <div class="gallery_modal_products_title_part">
                                            <h2 class="gallery_modal_products_title">
                                                Product List
                                            </h2>
                                        </div>

                                        {{-- Product --}}
                                        <div class="gallery_modal_products">

                                            <div class="gallery_modal_item">
                                                <div class="gallery_modal_btn">

                                                    <div class="gallerY_cart_img">
                                                        <img src="{{ asset('assets/images/two.jpg') }}" loading="lazy"
                                                            width="72" height="108"
                                                            alt="Printed Bardot Jersey Mini Dress">
                                                    </div>

                                                    <div class="gallerY_cart_btn">
                                                        <p>Printed Bardot Jersey Mini Dress</p>
                                                        <a href="{{ url('style/printed-bardot-jersey-mini-dress') }}"
                                                            target="_blank">
                                                            Shop Now
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                        {{-- Instagram Details --}}
                                        <div class="modal_body_instagram">

                                            <div class="modal_ins_name">
                                                <p class="instagram_part">
                                                    <a href="https://www.instagram.com/p/DQpNZI5iNmP/?img_index=1"
                                                        target="_blank" rel="noopener noreferrer">
                                                        @sunsetdesires
                                                    </a>
                                                </p>

                                                <p class="created_date_text">
                                                    04 November 2026
                                                </p>
                                            </div>

                                        </div>

                                        {{-- Instagram Comments --}}
                                        <div class="modal_body_instagram_text">
                                            <p>We might be heading into Winter but it's still Summer in my mind ☀️</p>

                                            <p>I'll be uploading my holiday outfits over the next couple of weeks so I
                                                can pretend it's still Summer ☀️</p>

                                            <p>🌴 Dress: @enorsia_uk</p>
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

</body>
<!------- Video close when modal is close js code -------->
<script>
    document.addEventListener("DOMContentLoaded", () => {

        // =====================================
        // 1. Gallery Category Filtering
        // =====================================

        const menuItems = document.querySelectorAll(".gallery_menu ul li");
        const galleryItems = document.querySelectorAll(".gallery_item");

        menuItems.forEach(item => {
            item.addEventListener("click", () => {

                const filter = item.getAttribute("data-filter");

                galleryItems.forEach(galleryItem => {

                    if (
                        filter === "all" ||
                        galleryItem.classList.contains(filter.replace(".", ""))
                    ) {
                        galleryItem.classList.remove("hidden");
                    } else {
                        galleryItem.classList.add("hidden");
                    }

                });

                // Update active menu
                menuItems.forEach(menu => menu.classList.remove("active"));

                item.classList.add("active");

            });
        });

    });
</script>

</html>
