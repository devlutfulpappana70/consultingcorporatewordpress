<?php
if(!empty($settings['menu'])) { 
    $p_menu = berich()->get_page_opt('p_menu'); 
    if(!empty($p_menu)) {
        $settings['menu'] = $p_menu;
    } ?>
    <div class="pxl-menu-hidden-sidebar <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
        <div class="pxl-menu-popup-overlay"></div>
        <div class="pxl-menu-button-wrap">
            <div class="pxl-button-label"><?php echo esc_html__('Menu', 'berich'); ?></div>
            <div class="pxl-menu-button">
                <div class="pxl-anchor-divider">
                    <div class="pxl-icon-line pxl-icon-line1"></div>
                    <div class="pxl-icon-line pxl-icon-line2"></div>
                    <div class="pxl-icon-line pxl-icon-line3"></div>
                </div>
            </div>
        </div>
        <div class="pxl-menu-popup-wrap">
            <div class="pxl-menu-popup-close">
                <i class="caseicon-close pxl-mr-12"></i>
                <?php echo esc_html__('close', 'berich'); ?>
            </div>
            <div class="pxl-menu-popup-inner">
                <?php if ( ! empty( $settings['logo_link']['url'] ) ) {
                    $widget->add_render_attribute( 'logo_link', 'href', $settings['logo_link']['url'] );

                    if ( $settings['logo_link']['is_external'] ) {
                        $widget->add_render_attribute( 'logo_link', 'target', '_blank' );
                    }

                    if ( $settings['logo_link']['nofollow'] ) {
                        $widget->add_render_attribute( 'logo_link', 'rel', 'nofollow' );
                    }
                }
                if(!empty($settings['logo']['id'])) : 
                    $img  = pxl_get_image_by_size( array(
                        'attach_id'  => $settings['logo']['id'],
                        'thumb_size' => 'full',
                    ) );
                    $thumbnail    = $img['thumbnail'];
                    ?>
                    <div class="pxl-logo <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
                        <?php if ( ! empty( $settings['logo_link']['url'] ) ) { ?><a <?php pxl_print_html($widget->get_render_attribute_string( 'logo_link' )); ?>><?php } ?>
                            <?php echo wp_kses_post($thumbnail); ?>
                        <?php if ( ! empty( $settings['logo_link']['url'] ) ) { ?></a><?php } ?>
                    </div>
                <?php endif; ?>
                <div class="pxl-menu-popup">
                    <?php wp_nav_menu(array(
                        'menu_class' => 'pxl-menu-hidden clearfix',
                        'walker'     => class_exists( 'PXL_Mega_Menu_Walker' ) ? new PXL_Mega_Menu_Walker : '',
                        'link_before'     => '<span class="pxl-menu-item-text">',
                        'link_after'      => '</span>',
                        'menu'        => wp_get_nav_menu_object($settings['menu']))
                    ); ?>
                </div>
            </div>
            <?php if(isset($settings['lists']) && !empty($settings['lists']) && count($settings['lists'])): ?>
            <div class="pxl-list-info">
                <?php foreach ($settings['lists'] as $key => $value): 
                    $link_key = $widget->get_repeater_setting_key( 'icon_link', 'value', $key );
                    if ( ! empty( $value['link']['url'] ) ) {
                        $widget->add_render_attribute( $link_key, 'href', $value['link']['url'] );

                        if ( $value['link']['is_external'] ) {
                            $widget->add_render_attribute( $link_key, 'target', '_blank' );
                        }

                        if ( $value['link']['nofollow'] ) {
                            $widget->add_render_attribute( $link_key, 'rel', 'nofollow' );
                        }
                    }
                    $link_attributes = $widget->get_render_attribute_string( $link_key ); ?>
                    <div class="pxl--item">
                        <a <?php echo implode( ' ', [ $link_attributes ] ); ?>>
                            <?php if(!empty($value['content'])) : ?><?php echo pxl_print_html($value['content'])?><?php endif; ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        </div>
    </div>
<?php } ?>