<!-- Contact Section Begin -->
<section class="contact-section spad">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="section-title">
					<h2><?php echo e(__('main.Location')); ?></h2>
					<p><?php echo e(__('main.Get_Direction_To_Center')); ?></p>
				</div>
				<div class="cs-text">
					<div class="ct-address">
						<span><?php echo e(__('main.Address')); ?>:</span>
						<p><?php echo option('Address', 'Jalan Pangkalan Jati 1 RT. 027 RW. 008 No. 45 Kelurahan Gandul, Kecamatan Cinere, Kota Depok, Jawa Barat 16512, Indonesia'); ?></p>
					</div>
					<ul>
						<li>
							<span><?php echo e(__('main.phone')); ?>:</span>
							<?php echo e(option('PhoneNumber', '')); ?>

						</li>
						<li>
							<span><?php echo e(__('main.Email')); ?>:</span>
							<?php echo e(option('Email', '')); ?>

						</li>
					</ul>
					<div class="ct-links">
						<span><?php echo e(__('main.Website')); ?>:</span>
						<p><?php if(option('Website')): ?><a href="<?php echo e(option('Website')); ?>" target="_blank" rel="noopener"><?php echo e(option('Website')); ?></a><?php endif; ?></p>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="cs-map">
					<?php if(option('Googlemap')): ?>
					<iframe
						src="<?php echo e(option('Googlemap')); ?>"
						width="600"
						height="400"
						class="cs-map-iframe"
						allowfullscreen=""
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade">
					</iframe>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Contact Section End --><?php /**PATH /Volumes/Muhajir/Pribadi/idspeakers/well-known (1)/resources/views/partials/contact.blade.php ENDPATH**/ ?>