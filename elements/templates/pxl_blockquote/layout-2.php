<div class="pxl-blockquote pxl-blockquote2 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner">
        <blockquote>
            <div class="pxl-item--description">
                <?php echo pxl_print_html($settings['desc']); ?>
                <?php if ( !empty($settings['pxl_icon']['value']) ) : ?>
                <div class="pxl-item--icon">
                    <?php \Elementor\Icons_Manager::render_icon( $settings['pxl_icon'], [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
                </div>
            <?php endif; ?>
            </div>
            <div class="pxl-item--holder">
                <?php if ( !empty($settings['image']['id']) ) : ?>
                    <div class="pxl-item--image pxl-mr-35">
                        <?php $img  = pxl_get_image_by_size( array(
                                'attach_id'  => $settings['image']['id'],
                                'thumb_size' => 'full',
                            ) );
                            $thumbnail    = $img['thumbnail'];
                        echo pxl_print_html($thumbnail); ?>
                    </div>
                <?php endif; ?>
                <div class="pxl-item--meta">
                    <h5 class="pxl-item--title"><?php echo pxl_print_html($settings['title']); ?></h5>
                    <div class="pxl-item--subtitle"><?php echo pxl_print_html($settings['sub_title']); ?></div>
                </div>
            </div>
        </blockquote>
    </div>
</div>