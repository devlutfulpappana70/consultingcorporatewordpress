<div class="pxl-author-box pxl-author-box1 <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner pxl-item--flexnw">
        <?php if ( !empty($settings['au_image']['id']) ) : ?>
            <div class="pxl-item--img pxl-mr-24">
                <?php $img_icon  = pxl_get_image_by_size( array(
                        'attach_id'  => $settings['au_image']['id'],
                        'thumb_size' => '80x80',
                    ) );
                    $thumbnail_icon    = $img_icon['thumbnail'];
                echo pxl_print_html($thumbnail_icon); ?>
            </div>
        <?php endif; ?>
        <div class="pxl-item--holder">
            <?php if ( !empty($settings['au_signature']['id']) ) : ?>
                <div class="pxl-item--signature">
                    <?php $img_signature  = pxl_get_image_by_size( array(
                            'attach_id'  => $settings['au_signature']['id'],
                            'thumb_size' => 'full',
                        ) );
                        $thumbnail_signature    = $img_signature['thumbnail'];
                    echo pxl_print_html($thumbnail_signature); ?>
                </div>
            <?php endif; ?>
            <h5 class="pxl-item--title"><?php echo pxl_print_html($settings['au_title']); ?></h5>
            <div class="pxl-item--position"><?php echo esc_attr($settings['au_position']); ?></div>
        </div>   
    </div>
</div>