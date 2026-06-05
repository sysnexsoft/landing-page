<!-- =========================
GALLERY MODAL
========================= -->
<div
    id="galleryModal"
    class="hidden fixed inset-0 z-[99999] bg-black/95"
>

    <!-- CLOSE -->
    <button
        onclick="closeGallery()"
        class="absolute top-4 right-4 z-50 w-12 h-12 rounded-full bg-white/10 text-white text-3xl"
    >
        ✕
    </button>

    <!-- PREV -->
    <button
        onclick="prevGallery()"
        class="absolute left-4 top-1/2 -translate-y-1/2 z-50 w-12 h-12 rounded-full bg-white/10 text-white text-3xl"
    >
        ‹
    </button>

    <!-- NEXT -->
    <button
        onclick="nextGallery()"
        class="absolute right-4 top-1/2 -translate-y-1/2 z-50 w-12 h-12 rounded-full bg-white/10 text-white text-3xl"
    >
        ›
    </button>

    <!-- IMAGE -->
    <div class="w-full h-full flex items-center justify-center p-4">

        <img
            id="galleryPreview"
            src=""
            class="max-w-full max-h-full object-contain rounded-2xl"
        >

    </div>

    <!-- COUNTER -->
    <div
        id="galleryCounter"
        class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white bg-white/10 px-4 py-2 rounded-full"
    >
        1 / 1
    </div>

</div>
<script>

    let galleryImages = [];
    let galleryIndex = 0;

    function initGallery(el)
    {
        // ALL GALLERY IMAGES
        const images = document.querySelectorAll(
            '.gallery_preview'
        );

        // IMAGE URL ARRAY
        galleryImages = [...images].map(img => img.src);

        // CURRENT INDEX
        galleryIndex = [...images].indexOf(el);

        updateGallery();

        document
            .getElementById('galleryModal')
            .classList.remove('hidden');

        document.body.style.overflow = 'hidden';
    }

    function updateGallery()
    {
        document.getElementById(
            'galleryPreview'
        ).src = galleryImages[galleryIndex];

        document.getElementById(
            'galleryCounter'
        ).innerText =
            (galleryIndex + 1) +
            ' / ' +
            galleryImages.length;
    }

    function closeGallery()
    {
        document
            .getElementById('galleryModal')
            .classList.add('hidden');

        document.body.style.overflow = '';
    }

    function nextGallery()
    {
        galleryIndex++;

        if (galleryIndex >= galleryImages.length) {
            galleryIndex = 0;
        }

        updateGallery();
    }

    function prevGallery()
    {
        galleryIndex--;

        if (galleryIndex < 0) {
            galleryIndex =
                galleryImages.length - 1;
        }

        updateGallery();
    }

    // KEYBOARD
    document.addEventListener('keydown', e => {

        const modal =
            document.getElementById('galleryModal');

        if (modal.classList.contains('hidden')) {
            return;
        }

        if (e.key === 'Escape') {
            closeGallery();
        }

        if (e.key === 'ArrowRight') {
            nextGallery();
        }

        if (e.key === 'ArrowLeft') {
            prevGallery();
        }
    });

</script>
