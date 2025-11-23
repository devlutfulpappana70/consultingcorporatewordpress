<?php if(isset($settings['content_listing']) && !empty($settings['content_listing']) && count($settings['content_listing'])): ?>
<div class="pxl-content-listing-wrap">
    <div class="pxl-content-listing pxl-content-listing1">
        <div class="pxl--divider pxl-divider--top wow pxlFullwidth" data-wow-delay="200ms"></div>
        <div class="pxl--divider pxl-divider--left wow pxlFullheight" data-wow-delay="200ms"></div>
        <div class="pxl--divider pxl-divider--right wow pxlFullheight" data-wow-delay="200ms"></div>
        <div class="pxl-listing-inner">
            <?php foreach ($settings['content_listing'] as $key => $value):
                $image = isset($value['image']) ? $value['image'] : '';
                $title = isset($value['title']) ? $value['title'] : '';
                $sub_title = isset($value['sub_title']) ? $value['sub_title'] : '';
                $desc = isset($value['desc']) ? $value['desc'] : '';
                $btn_link = isset($value['btn_link']) ? $value['btn_link'] : '';
                $link_key = $widget->get_repeater_setting_key( 'link', 'value', $key );
                if ( ! empty( $btn_link['url'] ) ) {
                    $widget->add_render_attribute( $link_key, 'href', $btn_link['url'] );

                    if ( $btn_link['is_external'] ) {
                        $widget->add_render_attribute( $link_key, 'target', '_blank' );
                    }

                    if ( $btn_link['nofollow'] ) {
                        $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                    }
                }
                $link_attributes = $widget->get_render_attribute_string( $link_key ); ?>
                <div class="pxl--item pxl-flex">
                    <div class="pxl--divider pxl-divider--bottom wow pxlFullwidth" data-wow-delay="200ms"></div>
                    <div class="pxl-item--holder pxl-pr-40 pxl-flex">
                        <div class="pxl-item--number">/<?php echo esc_attr($key+1); ?></div>
                        <div class="pxl-item--meta">
                            <div class="pxl-title--wrap">
                                <h5 class="pxl-item--title title-hover-line">
                                    <?php if ( ! empty( $btn_link['url'] ) ) : ?><a <?php echo implode( ' ', [ $link_attributes ] ); ?>><?php endif; ?>
                                        <?php echo esc_attr($title); ?>
                                    <?php if ( ! empty( $btn_link['url'] ) ) : ?></a><?php endif; ?>
                                </h5>
                                <?php if(!empty($image['id'])) {
                                    $img = pxl_get_image_by_size( array(
                                        'attach_id'  => $image['id'],
                                        'thumb_size' => '182x244',
                                        'class' => 'no-lazyload',
                                    ));
                                    $thumbnail_url = $img['thumbnail']; ?>
                                    <div class="pxl-item--image"><?php echo wp_kses_post($thumbnail_url); ?></div>
                                <?php } ?>
                            </div>
                            <div class="pxl-item--subtitle"><?php echo esc_attr($sub_title); ?></div>
                        </div>
                    </div>
                    <div class="pxl-item--right pxl-flex">
                        <div class="pxl-item--desc pxl-pr-20">
                            <div class="pxl-desc--inner">
                                <?php echo esc_attr($desc); ?>
                            </div>
                        </div>
                        <?php if ( ! empty( $btn_link['url'] ) ) : ?>
                            <div class="pxl-item--button pxl-mr-20">
                                <a <?php echo implode( ' ', [ $link_attributes ] ); ?>><i class="flaticon flaticon-right-up"></i></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>
