// ============================================
// MODULE: Influencer Page
// ============================================
(function() {
    'use strict';

    function initInfluencerPage() {
        if (typeof $ === 'undefined' || typeof jQuery === 'undefined') {
            console.warn('jQuery not ready yet, retrying...');
            setTimeout(initInfluencerPage, 50);
            return;
        }

        const $modal = $('#influOpenModal');
        const modalElement = document.getElementById('influOpenModal');
        const bsModal = modalElement ? new bootstrap.Modal(modalElement) : null;
        const cloudflareBaseUrl = window.APP?.config?.cloudflare || '';
        const baseUrl = window.location.origin;

        function getCloudflareImageUrl(imagePath, width = 500) {
            if (!imagePath) return '';
            const imageId = imagePath.split('/').pop();
            return width ? `${cloudflareBaseUrl}${imageId}/w=${width}` : `${cloudflareBaseUrl}${imageId}/public`;
        }

        // ============================================
        // MODULE: Gallery Filter
        // ============================================
        const menuItems = document.querySelectorAll('.gallery_menu ul li');
        const galleryItems = document.querySelectorAll('.gallery_item');

        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');

                galleryItems.forEach(galleryItem => {
                    if (filter === 'all' || galleryItem.classList.contains(filter.slice(1))) {
                        galleryItem.classList.remove('hidden');
                    } else {
                        galleryItem.classList.add('hidden');
                    }
                });

                menuItems.forEach(menu => menu.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // ============================================
        // MODULE: Modal Management
        // ============================================
        const influencersData = window.influencersData || [];

        $(document).on('click', '.opemInfModal', function() {
            const influencerId = parseInt($(this).attr('id'));
            const singleInf = influencersData.find(influencer => parseInt(influencer.id) === influencerId);

            if (!singleInf) return;

            const $modalBodyImg = $modal.find('.modal_body_img img');
            const $modalBodyVideo = $modal.find('.modal_body_video');
            const $modalBodyVideoIframe = $modalBodyVideo.find('iframe');

            if (singleInf.video_url) {
                $modalBodyVideoIframe.attr('src', singleInf.video_url);
                $modalBodyVideo.removeClass('d-none');
                $modalBodyImg.addClass('d-none');
            } else if (singleInf.image) {
                const imageUrl = getCloudflareImageUrl(singleInf.image, 500);
                $modalBodyImg.attr('src', imageUrl).removeClass('d-none');
                $modalBodyVideo.addClass('d-none');
            }

            $modal.find('.influncer_link')
                .attr('href', singleInf.instagram_url_link)
                .text(singleInf.instagram_name);
            $modal.find('.created_date_text').text(singleInf.date);

            $modal.find('.modal_body_instagram_text').html(
                singleInf.comments ? singleInf.comments.join('') : ''
            );

            const $productsContainer = $modal.find('.gallery_modal_products');
            $productsContainer.empty();

            if (singleInf.products && singleInf.products.length > 0) {
                singleInf.products.forEach(product => {
                    const imageUrl = getCloudflareImageUrl(product.product_image, 500);
                    const productHtml = `
                        <div class="gallery_modal_item">
                            <div class="gallery_modal_btn">
                                <div class="gallerY_cart_img">
                                    <img src="${imageUrl}" loading="lazy" class="image_skelaton" width="72" height="108" alt="${product.product_name || ''}" title="${product.product_name || ''}">
                                </div>
                                <div class="gallerY_cart_btn">
                                    <p>${product.product_name || ''}</p>
                                    <a href="${baseUrl}/${product.product_url || '#'}" target="_blank">shop now</a>
                                </div>
                            </div>
                        </div>
                    `;
                    $productsContainer.append(productHtml);
                });
            }

            if (bsModal) {
                bsModal.show();
            }
        });

        // ============================================
        // MODULE: Video Stop on Modal Close
        // ============================================
        if (modalElement) {
            modalElement.addEventListener('hidden.bs.modal', function() {
                const $iframe = $(this).find('iframe');
                if ($iframe.length) {
                    const src = $iframe.attr('src');
                    $iframe.attr('src', '');
                    setTimeout(() => {
                        $iframe.attr('src', src);
                    }, 200);
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initInfluencerPage);
    } else {
        initInfluencerPage();
    }
})();

