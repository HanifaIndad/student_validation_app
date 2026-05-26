<?= $this->extend('layouts/web_auth') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('auth_label') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="min-h-[82vh] bg-black flex items-center justify-center lg:justify-between px-6 py-16">

    <!-- Left: Vape banner -->
    <div class="hidden lg:flex flex-1 flex-col justify-center pl-8 xl:pl-48 pr-8">
        <p class="text-xs uppercase tracking-widest text-gray-500 mb-3">Welcome back</p>
        <h1 class="text-5xl font-extrabold uppercase text-white leading-tight mb-6">
            Premium Vape Products
        </h1>
        <p class="text-gray-400 text-sm mb-10 max-w-xs">
            Log in to browse exclusive collections, track your reservations, and enjoy a seamless shopping experience.
        </p>
    </div>

    <!-- Right: Form Card -->
    <div class="w-full max-w-sm bg-white p-8 mx-auto lg:mx-0 lg:mr-72 shadow-xl flex-shrink-0">

        <h2 class="text-xl font-bold mb-6">Login</h2>

        <form method="post" action="/login">
            <?= csrf_field() ?>

            <div class="mb-4">
                <input type="text" name="email" placeholder="Email or Username"
                       value="<?= old('email') ?>" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <div class="mb-5">
                <input type="password" name="password" placeholder="Password" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <button type="submit"
                    class="w-full bg-black text-white text-[11px] uppercase font-bold tracking-widest py-3 hover:bg-gray-800 btn-transition">
                Login
            </button>
        </form>

        <div class="mt-5 text-center text-xs text-gray-500">
            Don't have an account?
            <a href="<?= base_url('signup') ?>" class="font-bold text-black underline underline-offset-2 hover:text-emerald-600">
                Sign Up
            </a>
        </div>

    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Oops...', text: '<?= session()->getFlashdata('error') ?>', confirmButtonColor: '#000' });
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({ icon: 'success', title: 'Success!', text: '<?= session()->getFlashdata('success') ?>', confirmButtonColor: '#000' });
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            Swal.fire({ icon: 'error', title: 'Oops...', text: '<?= esc($error) ?>', confirmButtonColor: '#000' });
        <?php endforeach; ?>
    <?php endif; ?>
</script>
<?= $this->endSection() ?>
