<div class="pxl-process-single pxl-process-single1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
	<div class="pxl-item--holder">
		<div class="pxl-item--meta">
		    <h5 class="pxl-item--title pxl-empty"><?php echo pxl_print_html($settings['title']); ?></h5>
		    <div class="pxl-item--desc pxl-empty"><?php echo pxl_print_html($settings['desc']); ?></div>
		</div>
	    <div class="pxl-item--number pxl-ml-24"><?php echo esc_attr($settings['number']); ?></div>
	</div>
    <div class="pxl-item--box">
    	<?php if ( !empty($settings['pxl_icon']['value']) ) : ?>
	        <div class="pxl-item--icon">
	            <?php \Elementor\Icons_Manager::render_icon( $settings['pxl_icon'], [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
	        </div>
	    <?php endif; ?>
	    <div class="pxl-line--shape"></div>
    </div>
</div>