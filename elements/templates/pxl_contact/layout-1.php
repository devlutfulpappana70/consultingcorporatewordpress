<div class="pxl-contact pxl-contact1 <?php echo esc_attr($settings['style'].' '.$settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner pxl-flex">
        <?php if ( !empty($settings['pxl_icon']['value']) ) : ?>
            <div class="pxl-item--icon pxl-mr-10">
                <?php \Elementor\Icons_Manager::render_icon( $settings['pxl_icon'], [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
            </div>
        <?php endif; ?>
        <div class="pxl-item--meta">
            <div class="pxl-item--subtitle pxl-empty"><?php echo esc_attr($settings['sub_title']); ?></div>
            <h3 class="pxl-item--title pxl-empty"><?php echo esc_attr($settings['title']); ?></h3>
        </div>
        <?php if(!empty($settings['link'])) : ?>
            <a class="pxl-item--link" href="<?php echo esc_attr($settings['link']); ?>"></a>
        <?php endif; ?>
    </div>
</div>