	<script>
		<?php if (session()->getFlashdata('error')): ?>
			Swal.fire({
				icon: 'error',
				title: 'Oops...',
				text: '<?= session()->getFlashdata('error') ?>',
				confirmButtonColor: '#d33'
			});
		<?php endif; ?>

		<?php if (session()->getFlashdata('success')): ?>
			Swal.fire({
				icon: 'success',
				title: 'Success!',
				text: '<?= session()->getFlashdata('success') ?>',
				confirmButtonColor: '#3085d6'
			});
		<?php endif; ?>

		<?php if (session()->getFlashdata('errors')): ?>
			<?php foreach (session()->getFlashdata('errors') as $error): ?>
				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					text: '<?= esc($error) ?>',
					confirmButtonColor: '#d33'
				});
			<?php endforeach; ?>
		<?php endif; ?>
	</script>
</body>

</html>
