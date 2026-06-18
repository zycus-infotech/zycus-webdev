<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
class CAF_PRO_Builder_Framework
{
    public $builder_data;
    public $common_data;
    public $filter_layout_data;
    public $post_layout_data;
    public $preview_data;
    public $misc_preview_data;
    public $misc_container_data;
    public $filter_preview_data;
    public $filter_layout_extra_data;
    public $filter_layout_loop_data;
    public $post_preview_data;
    public $post_layout_loop_data;
    public function __construct($builderdata)
    {
        $this->builder_data = $builderdata;
        $this->common_data = $builderdata->common_data;
        $this->filter_layout_data = $builderdata->filter_layout_data;
        $this->post_layout_data = $builderdata->post_layout_data;
        $this->preview_data = $builderdata->common_data->preview_template_data;
        $this->misc_preview_data = $this->preview_data->misc_preview_data;
        $this->misc_container_data = $this->misc_preview_data->container;
        $this->filter_preview_data = $this->preview_data->filter_preview_data;
        $this->filter_layout_extra_data = $this->filter_layout_data->extra_data;
        $this->filter_layout_loop_data = $this->filter_layout_data->initial_data;
        $this->post_preview_data = $this->preview_data->post_preview_data;
        $this->post_layout_loop_data = $this->post_layout_data->initial_data;
        echo "<pre>";
        //print_r($this->filter_layout_data);
        //print_r($this->filter_layout_data);

        echo "</pre>";
        echo $this->build_front_template();
    }

    public function build_front_template()
    {
        $filter_position_class = $this->get_filter_position_class();
        echo "<div class='caf-builder-container $filter_position_class'>";
        $custom_css = $this->generateCss($this->misc_container_data->style->desktop->default, '.caf-builder-container');
        $custom_css .= $this->generateCss($this->filter_preview_data->style->desktop->default, '.caf-builder-container .filter-layout-container');
        //$custom_css .= $this->generateCss($this->post_preview_data->style->desktop->default, '.caf-builder-container .post-layout-container');
        wp_add_inline_style('caf-builder-style', $custom_css);

        if ($this->filter_layout_extra_data->filter_type == 'true') {
            $custom_class = '';
            if ($this->filter_preview_data->custom_class) {
                $custom_class = $this->filter_preview_data->custom_class;
            }
            // Generate Filter Layout
            echo "<div class='caf-builder-filter filter-layout-container" . (!empty($custom_class) ? " $custom_class" : "") . "'>";
            //echo "Filter Area";
            echo $this->build_filter_loop_data($this->filter_layout_loop_data);
            echo "</div>";
        }
        // echo "<pre>";
        // print_r($this->post_preview_data);
        // echo "</pre>";
        // Generate Post Layout
        $grid_class='';
        $grid_column='';
        if($this->post_preview_data->layout_type=='grid') {
            $this->post_preview_data->grid;
        $custom_css .= $this->generateCss($this->post_preview_data->grid->style->desktop->default, '.caf-builder-container .post-layout-container');
        wp_add_inline_style('caf-builder-style', $custom_css);
        $grid_class='caf-grid';
        if($this->post_preview_data->grid->device_columns->desktop) {
            $grid_column='caf-grid-'.$this->post_preview_data->grid->device_columns->desktop;
        }
        }
        echo "<div class='caf-builder-post post-layout-container" . (!empty($custom_class) ? " $custom_class" : "") . (!empty($grid_class) ? " $grid_class" : "") . (!empty($grid_column) ? " $grid_column" : "") ."'>";
        //echo "Post Area";
        echo $this->build_post_loop_data($this->post_layout_loop_data);
        echo "</div>";

        echo "</div>";
    }


    public function build_filter_loop_data($loop_data)
    {
        // echo "<pre>";
        // print_r($loop_data);
        // echo "</pre>";
        if ($loop_data && is_array($loop_data)) {
            foreach ($loop_data as $rowkey => $loop) {
                if ($loop->type == "row") {
                    $row_css = $this->generateCss($loop->style->default->desktop, ".row$rowkey");
                    wp_add_inline_style('caf-builder-style', $row_css);
                    echo "<div class='caf-builder-row-main row$rowkey'>";
                }
                if ($loop->data && is_array($loop->data)) {
                    foreach ($loop->data as $columnKey => $column) {
                        $column_css = $this->generateCss($column->style->default->desktop, ".column$columnKey");
                        wp_add_inline_style('caf-builder-style', $column_css);
                        if ($column->type == 'column') {
                            echo "<div class='caf-builder-column-main column$columnKey'>";
                        }
                        foreach ($column->data as $moduleKey => $module) {
                            echo $this->filter_module_rendered_html($module, $moduleKey);
                        }

                        if ($column->type == 'column') {
                            echo "</div>";
                        }
                    }
                }

                if ($loop->type == 'row') {
                    echo "</div>";
                }
            }
        }
    }
    public function build_post_loop_data($loop_data)
    {
        //echo "<pre>";
        //print_r( $this->builder_data);
        // print_r($this->common_data->post_type);
       // echo "</pre>";

        $args = [
            //     'paged' => $page,
            'post_type' => $this->common_data->post_type,
            //     'post_status' => 'publish',
            //     'posts_per_page' => $per_page,
            //     'tax_query' => $tax_qry,
            //     'orderby' => $default_order_by,
            //     'order' => $default_order,
        ];
        $qry = new WP_Query($args);
        $i = 0;
        
        if ($qry->have_posts()): while ($qry->have_posts()): $qry->the_post();
                global $post;
                $i++;
                echo "<div class='caf-builder-post-area'>";
                if ($loop_data && is_array($loop_data)) {
                    foreach ($loop_data as $rowkey => $loop) {

                        if ($loop->type == 'row') {
                            echo "<div class='caf-builder-row-main'>";
                        }
                        if ($loop->data && is_array($loop->data)) {

                            foreach ($loop->data as $columnKey => $column) {

                                if ($column->type == 'column') {
                                    echo "<div class='caf-builder-column-main'>";
                                }
                                foreach ($column->data as $moduleKey => $module) {



                                    // echo "<pre>";
                                    // print_r($module->style);
                                    // echo "</pre>";

                                    if ($module->key == 'image') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        $image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'original');
                                        echo "<img src='$image[0]'>";
                                        echo "</div>";
                                    }

                                    if ($module->key == 'title') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo get_the_title();
                                        echo "</div>";
                                        // echo "<pre>";
                                        // print_r($module->title);
                                        // echo "</pre>";
                                    }

                                    if ($module->key == 'author') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo 'Author';
                                        echo "</div>";
                                        // echo "<pre>";
                                        // print_r($module->title);
                                        // echo "</pre>";
                                    }
                                    if ($module->key == 'date') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo 'Date';
                                        echo "</div>";
                                    }
                                    if ($module->key == 'commentcount') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo '10';
                                        echo "</div>";
                                    }
                                    if ($module->key == 'excerpt') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo 'Here is the excerpt...';
                                        echo "</div>";
                                    }
                                    if ($module->key == 'button') {
                                        $css = $this->generateCss($module->style->default, ".caf-builder-module-main.caf-module-post.caf-module-$module->key");
                                        wp_add_inline_style('caf-builder-style', $css);
                                        echo "<div class='caf-builder-module-main caf-module-post caf-module-$module->key'>";
                                        echo 'Button';
                                        echo "</div>";
                                    }
                                }

                                if ($column->type == 'column') {
                                    echo "</div>";
                                }
                            }
                        }

                        if ($loop->type == 'row') {
                            echo "</div>";
                        }
                        // echo "<pre>";
                        // print_r($loop);
                        // echo "</pre>";
                    }
                }
                echo "</div>";
            endwhile;
            
        else:
            echo "no ";
        endif;
        
    }

    public function enqueue_font_family_from_object($font_family)
    {
        // Define a static variable to track already enqueued fonts
        static $enqueued_fonts = array();

        // Check if the font family is already enqueued
        if (! in_array($font_family, $enqueued_fonts)) {
            // If not enqueued, add it to the array
            $enqueued_fonts[] = $font_family;

            // Enqueue the font style
            wp_enqueue_style(
                'caf-builder-custom-font-' . sanitize_title($font_family),
                'https://fonts.googleapis.com/css?family=' . urlencode($font_family)
            );
        }
    }

    public function filter_module_rendered_html($module, $index)
    {
        // echo "<pre style='color:#333'>";
        //print_r($module);
        //print_r($module->style);
        //print_r($module->settings);
        // print_r($module->settings->multiple_term);
        // print_r($module->settings->enable_toggle);
        // print_r($module->settings->close_toggle);
        // print_r($module->settings->data_source);
        // print_r($module->settings->custom_field_data);

        // print_r($module->key);
        // print_r($index);
        // echo "</pre>";
        $tax_data = $module->settings->taxonomy_data;
        $css = $this->generateCss($module->style->default->desktop->container, ".caf-builder-module-main.caf-module-filter.caf-module-$index");
        wp_add_inline_style('caf-builder-style', $css);
        $multi_class = '';
        if ($module->settings->multiple_term == 'true') {
            $multi_class = 'multi-selection';
        }
        $toggle_class = '';
        if ($module->settings->enable_toggle == 'true') {
            $toggle_class = 'toggled';
        }
        $toggle_closed = '';
        if ($module->settings->close_toggle == 'true') {
            $toggle_closed = 'toggle_closed';
        }
        echo "<div class='caf-builder-module-main caf-module-filter caf_module_" . $module->key . " caf-module-" . $index .  (!empty($multi_class) ? " $multi_class" : "") . (!empty($toggle_class) ? " $toggle_class" : "") . (!empty($toggle_closed) ? " $toggle_closed" : "") . "'>";
        if ($module->settings->label->is_label == 'true') {
            echo '<div class="caf-filter-label-common label-header">';
            echo '<div class="caf-builder-custom-label">';

            // var_dump($module->style->default->desktop->header->fontFamily);
            $css = $this->generateCss($module->style->default->desktop->header, ".caf-filter-label-common .caf-builder-custom-label-inner.module-label-$index");
            wp_add_inline_style('caf-builder-style', $css);
            echo '<div class="caf-builder-custom-label-inner module-label-' . $index . '">' . $module->settings->label->value;
            if ($module->settings->enable_toggle == 'true') {
                echo '<span class="label-icon-common">';
                if ($module->settings->close_toggle == 'true') {
                    echo '<i class="fas fa-chevron-down"></i>';
                } else {
                    echo '<i class="fas fa-chevron-up"></i>';
                }
                echo '</span>';
            }
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        // echo "<pre>";
        // print_r($module->settings->dropdown_data->all_option->value);
        // echo "</pre>";
        echo "<ul class='caf-filter-main-container'>";
        foreach ($tax_data as $tax) {
            //var_dump($tax->key);
            $terms = $tax->term_data;
            $css = $this->generateCss($module->style->default->desktop->meta, "ul.caf-filter-main-container li.module-$index");
            wp_add_inline_style('caf-builder-style', $css);
            foreach ($terms as $t => $term) {

                if ($module->key == 'dropdown_filter' && $t == 0) {
                    echo "<li class='selection-list-default module-$index module-all-option' data-term-key='0' data-tax-key='$tax->key' data-module-index='$index'>";
                    echo "<span>" . $module->settings->dropdown_data->all_option->value . "</span>";
                    echo '<i class="fa fa-chevron-down" aria-hidden="true"></i>';
                    echo "</li>";
                }
                if ($module->key == 'dropdown_filter' && $t == 0) {
                    echo "<ul class='selection-list'>";
                }
                echo "<li class='module-$index' data-term-key='$term->key' data-tax-key='$tax->key' data-module-index='$index'>";
                echo "<label>";
                echo '<input type="checkbox" class="caf-taxo-input" value="' . $term->key . '">';
                echo $term->value;
                echo "</label>";
                echo "</li>";
                if ($module->key == 'dropdown_filter' && $t == count($terms)) {
                    echo "</ul>";
                }
            }
        }
        echo "</ul>";

        echo "</div>";
    }



    public function get_filter_position_class()
    {
        if ($this->filter_layout_extra_data->filter_type == 'true') {
            if ($this->filter_preview_data->filter_placement == 'top') {
                return 'filter-position-top';
            }
            if ($this->filter_preview_data->filter_placement == 'left') {
                return 'filter-position-left';
            }
            if ($this->filter_preview_data->filter_placement == 'right') {
                return 'filter-position-right';
            }
        }
    }
    public function camelCasetoCssString($styles)
    {
        $css = '';
        foreach ($styles as $key => $value) {
            // Convert camelCase to kebab-case: lowercase letters followed by uppercase letters
            $key = preg_replace('/([a-z])([A-Z])/', '$1-$2', $key);
            // Make the whole key lowercase to ensure it's in proper CSS format
            $key = strtolower($key);
            // Concatenate the CSS property and its value correctly
            $css .= $key . ":" . $value . ";";
        }
        return $css;
    }
    public function generateCss($cssObj, $div)
    {
        $cssString = '';
        $cssStrings = $this->camelCasetoCssString($cssObj);
        $cssString = "$div { $cssStrings }";
        if (isset($cssObj->fontFamily)) {
            $this->enqueue_font_family_from_object($cssObj->fontFamily);
        }
        return $cssString;
    }
}

new CAF_PRO_Builder_Framework($builderdata);
