<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class RJ_Swiper_Widget extends Widget_Base {

    public function get_name() {
        return 'rj_swiper';
    }

    public function get_title() {
        return 'RJ Swiper Slider';
    }

    public function get_icon() {
        return 'eicon-slider-full-screen';
    }

    public function get_categories() {
        return ['general'];
    }

    // public function get_style_depends() {
    //     return ['swiper-css', 'rj-swiper-style'];
    // }

    //add custom css and font awesome at once
    public function get_style_depends() {
    return ['swiper-css', 'rj-swiper-style', 'rj-font-awesome'];
    }

    public function get_script_depends() {
        return ['swiper-js', 'rj-swiper-init'];
    }

    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'slides_section',
            [
                'label' => 'Slides',
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control('image', [
            'label' => 'Image',
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
        ]);

        $repeater->add_control('category', [
            'label' => 'Category',
            'type' => Controls_Manager::TEXT,
            'default' => 'Adventure',
        ]);

        $repeater->add_control('title', [
            'label' => 'Title',
            'type' => Controls_Manager::TEXT,
            'default' => 'Sample Title',
        ]);

        $repeater->add_control('description', [
            'label' => 'Description',
            'type' => Controls_Manager::TEXTAREA,
            'default' => 'Sample description',
        ]);

        $repeater->add_control('price', [
            'label' => 'Price',
            'type' => Controls_Manager::TEXT,
            'default' => '20',
        ]);

        $repeater->add_control('units', [
            'label' => 'Units',
            'type' => Controls_Manager::TEXT,
            'default' => 'unit',
        ]);

        $repeater->add_control('button_link', [
            'label' => 'Button Link',
            'type' => Controls_Manager::URL,
        ]);

        $this->add_control('slides', [
            'label' => 'Slides',
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
        ]);

        $this->end_controls_section();

         // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => 'Text Style',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Color Control
        $this->add_control(
            'catagory_color',
            [
                'label' => 'Catagory Color',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rj-post-catagory *' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'catagory_typography',
                'label' => 'Typography',
                'selector' => '{{WRAPPER}} .rj-post-catagory *',
            ]
        );

        // Color Control
        $this->add_control(
            'catagory_color',
            [
                'label' => 'Catagory Color',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rj-post-catagory *' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'catagory_typography',
                'label' => 'Typography',
                'selector' => '{{WRAPPER}} .rj-post-catagory *',
            ]
        );

        // Color Control
        $this->add_control(
            'title_color',
            [
                'label' => 'Title Color',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rj-post-title *' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => 'Title Typography',
                'selector' => '{{WRAPPER}} .rj-post-title *',
            ]
        );

        // Color Control
        $this->add_control(
            'description_color',
            [
                'label' => 'Description Color',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rj-post-description *' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Typography Control
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => 'Description Typography',
                'selector' => '{{WRAPPER}} .rj-post-description *',
            ]
        );

        // content Background Color
        $this->add_control(
            'content_bg_color',
            [
                'label' => 'Content Background Color',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .rj-post-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

         // pagination show and hide
        $this->add_control(
            'show_pagination',
            [
                'label' => 'Show Pagination',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'Show',
                'label_off' => 'Hide',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        ?>

        <section class="rj-section">
            <div class="rj-container-wrapper">

                <div class="rj-content-slider-wrapper">
                    <div class="swiper rj-post">
                        <div class="swiper-wrapper">

                            <?php foreach ($settings['slides'] as $slide) : ?>

                                <div class="swiper-slide">
                                    <div class="rj-post-item">
                                        <div class="rj-post-content-wrapper">

                                            <div class="rj-post-img-wrapper">
                                                <div class="rj-post-img">
                                                    <a href="<?php echo esc_url($slide['button_link']['url']); ?>">
                                                        <img src="<?php echo esc_url($slide['image']['url']); ?>" alt="">
                                                    </a>
                                                </div>

                                                <div class="rj-post-catagory">
                                                    <span><?php echo esc_html($slide['category']); ?></span>
                                                </div>
                                            </div>

                                            <div class="rj-post-content">
                                                <div class="rj-post-title">
                                                        <h4>
                                                            <a href="<?php echo esc_url($slide['button_link']['url']); ?>">
                                                                <?php echo esc_html($slide['title']); ?>
                                                            </a>
                                                        </h4>
                                                </div>

                                                <div class="rj-post-description">
                                                    <p><?php echo esc_html($slide['description']); ?></p>
                                                </div>

                                                <div class="rj-post-price-wrapper">
                                                    <span>
                                                        <?php echo esc_html($slide['price']); ?><span class="rj-unit">/<?php echo esc_html($slide['units']); ?></span>
                                                    </span>

                                                    <a class="rj-btn" href="<?php echo esc_url($slide['button_link']['url']); ?>">
                                                        <i class="fas fa-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="rj-next swiper-button-next"><i class="fas fa-arrow-right"></i></div>
                        <div class="rj-prev swiper-button-prev"><i class="fas fa-arrow-left"></i></div>
                        <!-- inorder to show or hide the pagination -->
                        <?php if ($settings['show_pagination'] === 'yes') : ?>
                            <div class="rj-pagination swiper-pagination"></div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </section>

        <?php
    }
}