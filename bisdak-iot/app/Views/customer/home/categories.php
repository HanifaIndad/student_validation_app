<!-- BEGIN: Categories Grid -->
<section class="py-16 px-4 max-w-7xl mx-auto border-t border-gray-100">
    <h2 class="text-2xl font-black uppercase tracking-tight mb-8">Browse Categories</h2>

    <div class="relative">
        <!-- Left Arrow -->
        <button
            id="scrollLeft"
            class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white hover:bg-gray-100 shadow-lg rounded-full p-3 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            aria-label="Scroll left">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Categories Container -->
        <div id="categoriesContainer" class="overflow-x-auto scroll-smooth scrollbar-hide">
            <div class="flex gap-6">
                <?php
                $fallbackImage = 'https://placehold.co/600x400/e5e7eb/9ca3af?text=No+Image';

                foreach ($categories as $category):
                    $image = !empty($category['category_image'])
                        ? base_url('uploads/categories/' . esc($category['category_image']))
                        : $fallbackImage;
                ?>
                    <a href="<?= base_url('customer/' . esc($category['category_slug'])) ?>"
                        class="relative aspect-video overflow-hidden group block flex-shrink-0 w-80">
                        <img
                            alt="<?= esc($category['category_name']) ?>"
                            class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-110"
                            src="<?= $image ?>" />
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <span class="text-white text-xl font-black uppercase tracking-widest border-2 border-white px-6 py-2">
                                <?= esc($category['category_name']) ?>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right Arrow -->
        <button
            id="scrollRight"
            class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white hover:bg-gray-100 shadow-lg rounded-full p-3 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            aria-label="Scroll right">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>
</section>
<!-- END: Categories Grid -->

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('categoriesContainer');
        const leftBtn = document.getElementById('scrollLeft');
        const rightBtn = document.getElementById('scrollRight');
        let autoScrollInterval;

        function updateButtons() {
            leftBtn.disabled = container.scrollLeft <= 0;
            rightBtn.disabled = container.scrollLeft >= container.scrollWidth - container.clientWidth - 1;
        }

        function scrollRight() {
            const maxScroll = container.scrollWidth - container.clientWidth;

            if (container.scrollLeft >= maxScroll - 1) {
                // Reset to beginning when reaching the end
                container.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                container.scrollBy({
                    left: 400,
                    behavior: 'smooth'
                });
            }
        }

        function startAutoScroll() {
            autoScrollInterval = setInterval(scrollRight, 3000);
        }

        function stopAutoScroll() {
            clearInterval(autoScrollInterval);
        }

        // Manual scroll buttons
        leftBtn.addEventListener('click', () => {
            stopAutoScroll();
            container.scrollBy({
                left: -400,
                behavior: 'smooth'
            });
            setTimeout(startAutoScroll, 5000); // Resume after 5 seconds
        });

        rightBtn.addEventListener('click', () => {
            stopAutoScroll();
            scrollRight();
            setTimeout(startAutoScroll, 5000); // Resume after 5 seconds
        });

        // Pause on hover
        container.addEventListener('mouseenter', stopAutoScroll);
        container.addEventListener('mouseleave', startAutoScroll);

        // Update button states
        container.addEventListener('scroll', updateButtons);

        // Initialize
        updateButtons();
        startAutoScroll();
    });
</script>