<div class="pxl-banner pxl-banner2">
	<div class="pxl-banner-inner">
		<?php if(!empty($settings['banner_image']['id'])) :
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['banner_image']['id'],
				'thumb_size' => 'full',
			));
			$thumbnail = $img['thumbnail']; ?>
			<div class="pxl-item--image">
				<?php echo pxl_print_html($thumbnail); ?>
			</div>
		<?php endif; ?>
		<?php if(!empty($settings['circle_image']['id'])) : ?>
			<div class="pxl-circle--box">
				<?php if(!empty($settings['circle_image']['id'])) :
					$img_circle = pxl_get_image_by_size( array(
						'attach_id'  => $settings['circle_image']['id'],
						'thumb_size' => '286x286',
					));
					$thumbnail_circle = $img_circle['thumbnail']; ?>
					<div class="pxl-circle--image pxl-image-spin-reverse">
						<?php echo pxl_print_html($thumbnail_circle); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if(!empty($settings['video_link'])) : ?>
	        <a class="pxl-btn-video pxl-action-popup" href="<?php echo esc_url($settings['video_link']); ?>">
                <i class="caseicon-play1"></i>
            </a>
	    <?php endif; ?>
	</div>
</div>