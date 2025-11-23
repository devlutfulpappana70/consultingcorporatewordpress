<div class="pxl-award-list1">
    <?php if(isset($settings['award']) && !empty($settings['award']) && count($settings['award'])): ?>
        <?php foreach ($settings['award'] as $key => $value):
            $title = isset($value['title']) ? $value['title'] : '';
            $sub_title = isset($value['sub_title']) ? $value['sub_title'] : '';
            $image = isset($value['image']) ? $value['image'] : ''; ?>
            <div class="pxl-award--item">
                <?php if(!empty($title)) : ?>
                    <h5 class="pxl-award--title pxl-mr-20"><?php echo esc_attr($title); ?></h5>
                <?php endif; ?>
                <?php if(!empty($sub_title)) : ?>
                    <div class="pxl-award--subtitle"><?php echo pxl_print_html($sub_title); ?></div>
                <?php endif; ?>
                <?php if ( !empty($image['id']) ) : ?>
                    <div class="pxl-award--image">
                        <?php $img = pxl_get_image_by_size( array(
                                'attach_id'  => $image['id'],
                                'thumb_size' => 'full',
                            ) );
                            $thumbnail  = $img['thumbnail'];
                        echo pxl_print_html($thumbnail); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>