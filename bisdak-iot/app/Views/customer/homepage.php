<?= $this->extend('layouts/web_main') ?>

<?= $this->section('content') ?>

<!-- Age Verification Modal -->
<div id="ageModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 backdrop-blur-sm" style="display:none!important">
    <div class="bg-white max-w-sm w-full mx-4 p-8 text-center shadow-2xl">
        <img src="<?= base_url('image/logo.jpg') ?>" alt="Bisdak Vape Shop" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-2 border-gray-200">
        <p class="text-[10px] uppercase tracking-widest text-gray-400 mb-2">Age Verification</p>
        <h2 class="text-2xl font-extrabold uppercase tracking-tight mb-3">Are you 21+?</h2>
        <p class="text-xs text-gray-500 mb-6 leading-relaxed">
            This website contains content about vape products intended for adults only.
            You must be 21 years or older to enter.
        </p>
        <div class="flex gap-3">
            <button onclick="confirmAge()" class="flex-1 bg-black text-white py-3 text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition-colors">
                Yes, I'm 21+
            </button>
            <button onclick="denyAge()" class="flex-1 border border-gray-300 text-gray-600 py-3 text-xs font-bold uppercase tracking-widest hover:bg-gray-100 transition-colors">
                No, Exit
            </button>
        </div>
    </div>
</div>

    <?= $this->include('customer/home/hero') ?>

    <?= view('customer/home/best_sellers', ['bestSellers' => $bestSellers]) ?>

    <?= view('customer/home/new_arrivals', ['newArrivals' => $newArrivals]) ?>

    <?= view('customer/home/categories') ?>

    <?= $this->include('customer/home/inquiry_form') ?>


<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .fade-up-card {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }
    .fade-up-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
<script>
    // Age verification
    (function() {
        if (!sessionStorage.getItem('age_verified')) {
            const modal = document.getElementById('ageModal');
            modal.style.cssText = '';
        }
    })();

    function confirmAge() {
        sessionStorage.setItem('age_verified', '1');
        const modal = document.getElementById('ageModal');
        modal.style.opacity = '0';
        modal.style.transition = 'opacity 0.3s ease';
        setTimeout(() => modal.remove(), 300);
    }

    function denyAge() {
        window.location.href = 'https://www.google.com';
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-up-card').forEach((card, i) => {
            card.style.transitionDelay = (i % 5) * 80 + 'ms';
            observer.observe(card);
        });
    });
</script>
<?php if (session()->getFlashdata('signup_success')): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Welcome!',
        text: <?= json_encode(session()->getFlashdata('signup_success')) ?>,
        position: 'top-end',
        toast: true,
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        background: '#10b981',
        color: '#ffffff',
        iconColor: '#ffffff'
    });
</script>
<?php endif; ?>
<?= $this->endSection() ?>