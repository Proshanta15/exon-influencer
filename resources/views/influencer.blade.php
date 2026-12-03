<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enorsia By Me</title>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/influencer.css'])
</head>

<body>

    <section id="select_section">

        <div class="influencer_section">
            <div id="influncer_body">

                {{-- Header --}}
                <div class="influencer_header_section text-center">
                    <div class="influncer_header">

                        <div class="influncer_title">
                            <h1>Enorsia By Me</h1>
                        </div>

                        <div class="influncer_text">
                            <p>
                                Highlight your fashion wins with
                                <span style="font-weight: bold">@enorsia</span>
                                and find yourself featured in this spot
                            </p>
                        </div>

                        <div class="influncer_upload">
                            <a href="{{ url('/contact') }}" class="share-title text-center" id="add_photo">
                                Add Your Photo
                            </a>
                        </div>

                    </div>
                </div>

                {{-- Gallery Filter --}}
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

                {{-- Influencer Gallery --}}
                <div class="img_mixer_section img-mixer">
                    <div class="gallery_items img-gallery">

                        @forelse ($influencers as $influencer)
                            <div class="gallery_item mix {{ strtolower($influencer->category_name) }}">

                                <div class="opemInfModal" data-bs-toggle="modal"
                                    data-bs-target="#influOpenModal{{ $influencer->id }}">

                                    <div class="gallery_img">
                                        <div class="img_part">

                                            {{-- Influencer Image --}}
                                            <img src="{{ $influencer->image ? asset($influencer->image) : asset('assets/images/placeholder.jpg') }}"
                                                loading="lazy" width="369" height="400" class="image_skelaton"
                                                alt="{{ $influencer->name }}" title="{{ $influencer->name }}">

                                            {{-- Play Icon --}}
                                            @if ($influencer->video_url)
                                                <div class="gallery_play">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="60"
                                                        height="60" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10" fill="none"
                                                            stroke="#fff" stroke-width="1.5" />
                                                        <path d="M10 8L16 12L10 16V8Z" fill="#fff" />
                                                    </svg>
                                                </div>
                                            @endif

                                            {{-- Bottom Right Icons --}}
                                            <div class="gallery_cart">

                                                {{-- Eye Icon --}}
                                                <div class="gallery_eye">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="30"
                                                        height="30" viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                        stroke-width="1.5">
                                                        <path d="M2 12s3.6-7 10-7s10 7 10 7s-3.6 7-10 7S2 12 2 12Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                </div>

                                                {{-- Instagram Icon --}}
                                                <div class="gallery_instagram_icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="26"
                                                        height="26" viewBox="0 0 24 24" fill="none" stroke="#fff"
                                                        stroke-width="1.5">
                                                        <rect x="3" y="3" width="18" height="18"
                                                            rx="5" />
                                                        <circle cx="12" cy="12" r="4" />
                                                        <circle cx="17.5" cy="6.5" r="1" fill="#fff" />
                                                    </svg>
                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        @empty
                            <div class="text-center">
                                <p>No influencers available at the moment.</p>
                            </div>
                        @endforelse

                    </div>
                </div>

            </div>
        </div>

        {{-- Influencer Modals --}}
        <div class="gallery_modal">

            @foreach ($influencers as $influencer)
                <div class="modal fade" id="influOpenModal{{ $influencer->id }}" tabindex="-1"
                    aria-labelledby="influOpenModalLabel{{ $influencer->id }}" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered custom-modal-width">
                        <div class="modal-content">

                            {{-- Modal Header --}}
                            <div class="modal-header index_inf_header">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                </button>
                            </div>

                            {{-- Modal Body --}}
                            <div class="modal-body">
                                <div class="gallery_modal_body">

                                    <div class="gallery_modal_top">

                                        {{-- Influencer Video / Image --}}
                                        <div class="modal_body_img">

                                            <div class="modal_body_video" style="position: relative;">
                                                @if ($influencer->video_url)
                                                    <iframe title="{{ $influencer->name }} video"
                                                        id="myVideo{{ $influencer->id }}"
                                                        src="{{ $influencer->video_url }}" loading="lazy"
                                                        style="border: none; position: absolute; top: 0; left: 0; height: 100%; width: 100%; border-radius: 0px;"
                                                        allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;"
                                                        allowfullscreen>
                                                    </iframe>
                                                @else
                                                    <img src="{{ asset($influencer->image) }}"
                                                        alt="{{ $influencer->name }}" class="w-100">
                                                @endif
                                            </div>

                                        </div>

                                        {{-- Influencer Details --}}
                                        <div class="modal_body_text">

                                            {{-- Product Title --}}
                                            <div class="gallery_modal_products_title_part">
                                                <h2 class="gallery_modal_products_title">
                                                    Product List
                                                </h2>
                                            </div>

                                            {{-- Products --}}
                                            <div class="gallery_modal_products">

                                                @forelse ($influencer->products as $product)
                                                    <div class="gallery_modal_item">
                                                        <div class="gallery_modal_btn">

                                                            <div class="gallerY_cart_img">
                                                                @if ($product->product_image)
                                                                    <img src="{{ asset($product->product_image) }}"
                                                                        loading="lazy" width="72" height="108"
                                                                        alt="{{ $product->product_name }}">
                                                                @endif
                                                            </div>

                                                            <div class="gallerY_cart_btn">
                                                                <p>{{ $product->product_name }}</p>

                                                                @if ($product->product_url)
                                                                    <a href="{{ $product->product_url }}"
                                                                        target="_blank" rel="noopener noreferrer">
                                                                        Shop Now
                                                                    </a>
                                                                @endif
                                                            </div>

                                                        </div>
                                                    </div>

                                                @empty
                                                    <p>No products available.</p>
                                                @endforelse

                                            </div>

                                            {{-- Instagram Details --}}
                                            <div class="modal_body_instagram">

                                                <div class="modal_ins_name">

                                                    @if ($influencer->instagram_name)
                                                        <p class="instagram_part">

                                                            @if ($influencer->instagram_url_link)
                                                                <a href="{{ $influencer->instagram_url_link }}"
                                                                    target="_blank" rel="noopener noreferrer">
                                                                    {{ $influencer->instagram_name }}
                                                                </a>
                                                            @else
                                                                {{ $influencer->instagram_name }}
                                                            @endif

                                                        </p>
                                                    @endif

                                                    @if ($influencer->date)
                                                        <p class="created_date_text">
                                                            {{ \Carbon\Carbon::parse($influencer->date)->format('d F Y') }}
                                                        </p>
                                                    @endif

                                                </div>
                                            </div>

                                            {{-- Instagram Comments --}}
                                            <div class="modal_body_instagram_text">

                                                @forelse ($influencer->comments as $comment)
                                                    <p>{{ $comment->comment }}</p>
                                                @empty
                                                    <p>No comments available.</p>
                                                @endforelse

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </section>

    {{-- Gallery Category Filtering --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {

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

                    menuItems.forEach(menu => menu.classList.remove("active"));

                    item.classList.add("active");

                });

            });

        });
    </script>

</body>

</html>
