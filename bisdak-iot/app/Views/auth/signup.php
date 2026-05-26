<?= $this->extend('layouts/web_auth') ?>

<?= $this->section('title') ?>Sign Up<?= $this->endSection() ?>

<?= $this->section('auth_label') ?>Sign Up<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="min-h-[82vh] bg-black flex items-center justify-center lg:justify-between px-6 py-16">

    <!-- Left: Vape banner -->
    <div class="hidden lg:flex flex-1 flex-col justify-center pl-8 xl:pl-48 pr-8">
        <p class="text-xs uppercase tracking-widest text-gray-500 mb-3">Join us today</p>
        <h1 class="text-5xl font-extrabold uppercase text-white leading-tight mb-6">
            Create Your Account
        </h1>
        <p class="text-gray-400 text-sm mb-10 max-w-xs">
            Sign up to start shopping for premium vape products, track reservations, and enjoy exclusive member benefits.
        </p>
    </div>

    <!-- Right: Form Card -->
    <div class="w-full max-w-sm bg-white p-8 mx-auto lg:mx-0 lg:mr-72 shadow-xl flex-shrink-0">

        <h2 class="text-xl font-bold mb-6">Sign Up</h2>

        <form method="post" action="<?= base_url('signup') ?>">
            <?= csrf_field() ?>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <input type="text" name="first_name" placeholder="First name"
                       value="<?= old('first_name') ?>" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                <input type="text" name="last_name" placeholder="Last name"
                       value="<?= old('last_name') ?>" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <div class="mb-3">
                <input type="text" name="username" placeholder="Username"
                       value="<?= old('username') ?>" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <div class="mb-3">
                <input type="email" name="email" placeholder="Email"
                       value="<?= old('email') ?>" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <div class="mb-3">
                <input type="password" name="password" placeholder="Password (min. 6 characters)" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <div class="mb-5">
                <input type="password" name="confirm_password" placeholder="Confirm password" required
                       class="w-full border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
            </div>

            <button type="submit"
                    class="w-full bg-black text-white text-[11px] uppercase font-bold tracking-widest py-3 hover:bg-gray-800 btn-transition">
                Create Account
            </button>
        </form>

        <div class="mt-5 text-center text-xs text-gray-500">
            Already have an account?
            <a href="<?= base_url('login') ?>" class="font-bold text-black underline underline-offset-2 hover:text-emerald-600">
                Sign In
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
