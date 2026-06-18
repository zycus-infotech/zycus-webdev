<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
function UpperToLower($key)
{
    $result = preg_replace('/([A-Z])/', '-$1', $key);
    $result = strtolower($result);
    return ($result);
}
include TC_CAF_PRO_PATH . 'includes/query-variables.php';
$i = 0;
$options = '';
$extra_data = '';

if (get_option($caf_post_layout)) {
    $all_data = get_option($caf_post_layout);
    $options = $all_data['post_layout'];
    $extra_data = $all_data['extra_data'];
}


// echo "<pre>";
// print_r($extra_data->bg_color);
// echo "</pre>";

function generateModuleCSS($settings, $state, $style)
{
    $ar = [];
    foreach ($style->$state as $item => $value) {
        $filter_item = UpperToLower($item);
        $deletedval = "";
        foreach ($ar as $index => $data) {
            $valuearr = explode(":", $data);
            if ($filter_item == $valuearr[0]) {
                $deletedval = $data;
            }
        }
        $filtered_data = array_filter($ar, function ($e) use ($deletedval) {
            return $e !== $deletedval;
        });
        $ar = $filtered_data;
        if ($item != "backgroundImage") {
            if ($filter_item != "label" && $filter_item != "meta") {
                $ar[] = $filter_item . ":" . $style->$state->$item . ";";
            }
        } else {
            if ($settings->background_image == 'post-img') {
                $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                if ($post_thumbnail_url != "") {
                    $ar[] = $filter_item . ":" . "url(" . $post_thumbnail_url . ");";
                }
            } else {
                $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->$item) . ");";
            }
        }
    }
    return implode(" ", $ar);
}
function generateCSS($state, $style)
{
    $ar = [];
    foreach ($style->$state as $item => $value) {
        $filter_item = UpperToLower($item);
        $deletedval = "";
        foreach ($ar as $index => $data) {
            $valuearr = explode(":", $data);
            if ($filter_item == $valuearr[0]) {
                $deletedval = $data;
            }
        }
        $filtered_data = array_filter($ar, function ($e) use ($deletedval) {
            return $e !== $deletedval;
        });
        $ar = $filtered_data;
        if ($item != "backgroundImage") {
            $ar[] = $filter_item . ":" . $style->$state->$item . ";";
        } else {
            $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->$item) . ");";
        }
    }
    return implode(" ", $ar);
}

function generateLabelCSS($state, $style)
{
    $ar = [];
    foreach ($style->$state->label as $item => $value) {
        $filter_item = UpperToLower($item);
        $deletedval = "";
        foreach ($ar as $index => $data) {
            $valuearr = explode(":", $data);
            if ($filter_item == $valuearr[0]) {
                $deletedval = $data;
            }
        }
        $filtered_data = array_filter($ar, function ($e) use ($deletedval) {
            return $e !== $deletedval;
        });
        $ar = $filtered_data;
        if ($item != "backgroundImage") {
            $ar[] = $filter_item . ":" . $style->$state->label->$item . ";";
        } else {
            $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->label->$item) . ");";
        }
    }
    return implode(" ", $ar);
}
function generateMetaCSS($state, $style)
{
    $ar = [];
    foreach ($style->$state->meta as $item => $value) {
        $filter_item = UpperToLower($item);
        $deletedval = "";
        foreach ($ar as $index => $data) {
            $valuearr = explode(":", $data);
            if ($filter_item == $valuearr[0]) {
                $deletedval = $data;
            }
        }
        $filtered_data = array_filter($ar, function ($e) use ($deletedval) {
            return $e !== $deletedval;
        });
        $ar = $filtered_data;
        if ($item != "backgroundImage") {
            $ar[] = $filter_item . ":" . $style->$state->meta->$item . ";";
        } else {
            $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->meta->$item) . ");";
        }
    }
    return implode(" ", $ar);
}


do_action("caf_content_before_post_loop", $id);
echo "<div class='caf-builder-post-layout-preview-wrapper' style='background-color:$extra_data->bg_color'>";
if ($qry->have_posts()) :
    while ($qry->have_posts()) :
        $qry->the_post();
        global $post;
        $post_id = get_the_ID();
        include TC_CAF_PRO_PATH . 'includes/post-variables.php';
        $i++;

        //echo "<article>";
?>
        <article class="caf-builder-layout-art caf-<?php echo $caf_post_layout; ?> caf-col-md-<?php echo esc_attr($caf_desktop_col); ?> caf-col-md-tablet<?php echo esc_attr($caf_tablet_col); ?> caf-col-md-mobile<?php echo esc_attr($caf_mobile_col); ?> <?php echo esc_attr($caf_special_post_class); ?><?php echo esc_attr($caf_post_animation); ?>" data-post-id="<?php echo esc_attr(get_the_id()); ?>">
    <?php
        if (!is_array($options)) {
            return;
        }
        foreach ($options as $rowkey => $row) {
            // echo $rowkey;
            //    echo "<pre>";
            //   print_r( $row->style);
            //   echo "</pre>";
            if ($row->type == 'row') {
                $row_bg_img_url = "";
                if ($row->settings->background_image == 'post-img') {
                    $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    if ($post_thumbnail_url != "") {
                        $row_bg_img_url = $post_thumbnail_url;
                    }
                }
                echo "<div style='background-image:url(" . $row_bg_img_url . ");' class='caf-builder-row caf-builder-row-main caf-row-" . $rowkey . "' >";
            }
            foreach ($row->data as $columnKey => $column) {
                if ($column->type == 'column') {
                    $col_bg_img_url = "";
                    if ($column->settings->background_image == 'post-img') {
                        $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if ($post_thumbnail_url != "") {
                            $col_bg_img_url = $post_thumbnail_url;
                        }
                    }
                    echo "<div style='background-image:url(" . $col_bg_img_url . ");' class='caf-builder-column caf-builder-column-main caf-column-" . $columnKey . "'>";
                    //echo $columnKey;
                }

                foreach ($column->data as $moduleKey => $module) {
                    // echo "<div class='caf-builder-module caf-builder-module-".$moduleKey." post-id-".$post_id."' module-title='".$module->key."'>";  
                    if ($module->key == "image") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        $image_size = 'thumbnail';
                        if ($module->settings->image_size != NULL) {
                            $image_size = $module->settings->image_size;
                        }
                        echo '<div style="background-image:url(' . $bg_img_url . ');" class="caf-builder-module-main caf-module-' . $module->key . ' caf-module-' . $moduleKey . ' post-id-' . $post_id . '"  module-title=' . $module->key . '  >';
                        $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if ($image_url != "") {
                            echo "<img src='" . $image_url . "' width='100%' >";
                        } else {
                            if ($module->settings->placeholder_image) {
                                echo "<img src='" . $module->settings->placeholder_image . "' width='100%' >";
                            } else {
                                echo "<img src='../wp-content/plugins/category-ajax-filter-pro/assets/unnamed.jpg' width='100%' >";
                            }
                        }
                        echo '</div>';
                    }
                    if ($module->key == "title") {
                        $title_type = $module->settings->link->type;
                        $title_target = $module->settings->link->target;

                        if ($title_target == "same-tab") {
                            $title_target = "_self";
                        } else {
                            $title_target = "_blank";
                        }
                        $title_url = '';
                        if ($title_type == 'post-url') {
                            $title_url = get_post_permalink();
                        } else {
                            $title_url = $module->settings->link->customlink;
                        }
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }

                        echo '<div style="background-image:url(' . $bg_img_url . ');" class="caf-builder-module-main caf-module-' . $module->key . ' caf-module-' . $moduleKey . ' post-id-' . $post_id . '" module-title=' . $module->key . '>';

                        if ($module->settings->link->visibility != "" && $module->settings->icons->visibility != "") {
                            echo ' <a class="caf-title" href="' . $title_url . '"target="' . $title_target . '"> ';

                            if ($module->settings->icons) {
                                if ($module->settings->icons->position == "before-title") {
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i>';
                                    echo get_the_title();
                                } else {
                                    echo get_the_title();
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i>';
                                }
                            }
                            echo '</a>';
                        } else if ($module->settings->link->visibility == "" && $module->settings->icons->visibility != "") {

                            if ($module->settings->icons) {
                                if ($module->settings->icons->position == "before-title") {
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i>';
                                    echo get_the_title();
                                } else {
                                    echo get_the_title();
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i>';
                                }
                            }
                        } else if ($module->settings->link->visibility != "" && $module->settings->icons->visibility == "") {
                            echo ' <a class="caf-title" href="' . $title_url . '"target="' . $title_target . '"> ';
                            echo get_the_title();
                            echo '</a>';
                        } else {
                            echo get_the_title();
                        }
                        echo '</div>';
                    }


                    if ($module->key == "excerpt") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        $excerpt_length = '';
                        if ($module->settings->excerptLength != "") {
                            $excerpt_length = $module->settings->excerptLength;
                        }
                        echo '<div style="background-image:url(' . $bg_img_url . '); -webkit-line-clamp:' . $excerpt_length . ';" class="caf-builder-module-main caf-module-' . $module->key . ' caf-module-' . $moduleKey . ' post-id-' . $post_id . '" module-title=' . $module->key . '>';
                        if ($module->settings->htmlRender === true) {
                            echo get_the_content();
                        } else {
                            echo get_the_excerpt();
                        }
                        echo '</div>';
                    }

                    if ($module->key == "button") {
                        // var_dump($module);
                        $button_value = $module->settings->changeButtonValue;
                        $button_target = $module->settings->link->target;
                        $button_type = $module->settings->link->type;

                        if ($button_target == "same-tab") {
                            $button_target = "_self";
                        } else {
                            $button_target = "_blank";
                        }

                        $button_url = '';
                        if ($button_type == 'post-url') {
                            $button_url = get_post_permalink();
                        } else {
                            $button_url = $module->settings->link->customlink;
                        }

                        if ($button_value == "") {
                            $button_text = "Read More";
                        } else {
                            $button_text = $button_value;
                        }

                        $bg_img_url_main = "";
                        $bg_img_url_link = "";

                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url_main = $post_thumbnail_url;
                            }
                        }
                        if ($module->settings->link->visibility != "") {
                            $bg_img_url_link = $bg_img_url_main;
                            $bg_img_url_main = "";
                        }

                        echo '<div style="background-image:url(' . $bg_img_url_main . ');" class="caf-builder-module-main caf-module-' . $module->key . ' caf-module-' . $moduleKey . ' post-id-' . $post_id . '" module-title=' . $module->key . '>';

                        if ($module->settings->link->visibility != "") {
                            echo ' <a style="background-image:url(' . $bg_img_url_link . ');" class="caf-read-more" href="' . $button_url . '"target="' . $button_target . '"> ';
                            if ($module->settings->icons->visibility != "") {
                                if ($module->settings->icons) {
                                    if ($module->settings->icons->position == "before-title") {
                                        echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i>';
                                        echo $button_text;
                                    } else {
                                        echo $button_text;
                                        echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i>';
                                    }
                                }
                            } else {
                                echo $button_text;
                            }
                            echo '</a>';
                        } else if ($module->settings->link->visibility == "" && $module->settings->icons->visibility != "") {
                            if ($module->settings->icons) {
                                if ($module->settings->icons->position == "before-title") {
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i>';
                                    echo $button_text;
                                } else {
                                    echo $button_text;
                                    echo '<i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i>';
                                }
                            }
                        }
                        // else if ($module->settings->link->visibility != "" && $module->settings->icons->visibility == "") {
                        //     echo ' <a class="caf-read-more" href="' . $button_url . '"target="' . $button_target . '"> ';
                        //     echo $button_text;
                        //     echo '</a>';
                        // } 
                        else {
                            echo $button_text;
                        }

                        echo '</div>';

                        //}
                    }
                    // var_dump($module);
                    if ($module->key == "customfield") {
                        $post_id = get_the_ID();
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        echo '<div style="background-image:url(' . $bg_img_url . ');" class="caf-builder-module-main caf-module-' . $module->key . ' caf-module-' . $moduleKey . ' post-id-' . $post_id . '" module-title=' . $module->key . '>';
                        $custom_field_value = "Custom Field Value";
                        if ($module->settings->customField != "") {
                            $res_data = get_post_meta($post_id, $module->settings->customField, true);
                            if (gettype($res_data) == 'array') {
                                $custom_field_value = $res_data[0];
                            } else {
                                $custom_field_value = $res_data;
                            }
                        }

                        if ($custom_field_value != "Custom Field Value" && $custom_field_value != "") {
                            if ($module->settings->label->is_label == 'true') {
                                $label_value = $module->settings->label->value;
                                echo "<div class='caf-builder-custom-filed-label'>";
                                if ($module->settings->label->icons->visibility === true && $module->settings->label->icons->position == "before-label" && $module->settings->label->icons->icon != "") {
                                    echo '<span class="caf-builder-post-layout-icon before custom-field-label "><i data-icon-name="' . $module->settings->label->icons->icon . '" value="' . $module->settings->label->icons->icon . '" class="' . $module->settings->label->icons->icon . '" style="margin-right: 5px;"></i></span>';
                                }
                                echo $label_value;
                                if ($module->settings->label->icons->visibility === true && $module->settings->label->icons->position == "after-label" && $module->settings->label->icons->icon != "") {
                                    echo '<span class="caf-builder-post-layout-icon after custom-field-label "><i data-icon-name="' . $module->settings->label->icons->icon . '" value="' . $module->settings->label->icons->icon . '" class="' . $module->settings->label->icons->icon . '" style="margin-left: 5px;"></i></span>';
                                }
                                echo "</div>";

                                echo "<div class='caf-builder-custom-filed-value'>$custom_field_value</div>";
                            } else {
                                echo "<div class='caf-builder-custom-filed-value'>$custom_field_value</div>";
                            }
                        }

                        echo '</div>';
                    }

                    if ($module->key == "author") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        echo "<div style='background-image:url(" . $bg_img_url . ");' class='caf-builder-module-main caf-module-" . $module->key . " caf-module-" . $moduleKey . " post-id-" . $post_id . "'>";
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "before-author" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon before author "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i></span>';
                        }
                        if (property_exists($module->settings, 'prefix') && property_exists($module->settings->prefix, 'globalValue')) {
                            if ($module->settings->prefix->globalValue != "") {
                                echo $module->settings->prefix->globalValue . " ";
                            }
                        }
                        echo get_the_author();
                        if (property_exists($module->settings, 'suffix') && property_exists($module->settings->suffix, 'globalValue')) {
                            if ($module->settings->suffix->globalValue != "") {
                                echo " " . $module->settings->suffix->globalValue;
                            }
                        }
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "after-author" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon after author "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i></span>';
                        }
                        echo "</div>";
                    }
                    if ($module->key == "date") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        echo "<div style='background-image:url(" . $bg_img_url . ");' class='caf-builder-module-main caf-module-" . $module->key . " caf-module-" . $moduleKey . " post-id-" . $post_id . "' module-title=" . $module->key . ">";
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "before-date" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon before date "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i></span>';
                        }
                        if ($module->settings->date_format) {
                            echo get_the_date($module->settings->date_format);
                        } else {
                            echo get_the_date('d-m-y');
                        }
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "after-date" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon after date "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i></span>';
                        }
                        echo "</div>";
                    }
                    if ($module->key == "commentcount") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        echo "<div style='background-image:url(" . $bg_img_url . ");' class='caf-builder-module-main caf-module-" . $module->key . " caf-module-" . $moduleKey . " post-id-" . $post_id . "' module-title=" . $module->key . ">";
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "before-comment" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon before comment-count "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-right: 5px;"></i></span>';
                        }
                        if ($module->settings->prefix) {
                            echo $module->settings->prefix->globalValue . " ";
                        }
                        echo get_comments_number();
                        if ($module->settings->suffix) {
                            echo " " . $module->settings->suffix->globalValue;
                        }
                        if ($module->settings->icons->visibility === true && $module->settings->icons->position == "after-comment" && $module->settings->icons->icon != "") {
                            echo '<span class="caf-builder-post-layout-icon after comment-count "><i data-icon-name="' . $module->settings->icons->icon . '" value="' . $module->settings->icons->icon . '" class="' . $module->settings->icons->icon . '" style="margin-left: 5px;"></i></span>';
                        }
                        echo "</div>";
                    }
                    if ($module->key == "categories") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        $cat = $module->settings->categories;
                        $categories = get_the_terms($post->ID, $cat);
                        foreach ($categories as $category) {
                            echo "<div style='background-image:url(" . $bg_img_url . ");' class='caf-meta-content-cats caf_module_cat_name caf_module_cat_name-" . $moduleKey . " term_tax_" . $category->taxonomy . " post-id-" . $post_id . "' module-title=" . $module->key . ">" . $category->name . "</div>";
                        }
                    }

                    if ($module->key == "customtext") {
                        $bg_img_url = "";
                        if ($module->settings->background_image == 'post-img') {
                            $post_thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            if ($post_thumbnail_url != "") {
                                $bg_img_url = $post_thumbnail_url;
                            }
                        }
                        echo "<div style='background-image:url(" . $bg_img_url . ");' class='caf-builder-module-main caf-module-" . $module->key . " caf-module-" . $moduleKey . "post-id-" . $post_id . "' module-title=" . $module->key . ">" . $module->settings->customText . "</div>";
                    }
                }
                if ($column->type == 'column') {
                    echo "</div>";
                }
            }
            if ($row->type == 'row') {
                echo "</div>";
            }
        }
        echo "</article>";

    endwhile;
    /**** Pagination*****/
    if (isset($_POST["params"]["load_more"])) {
        //do something
    } else {
        $caf_pagination->caf_ajax_pager($qry, $page, $caf_post_layout, $caf_pagi_type, $filter_id);
    }
    $response = [
        'status' => 200,
        'found' => $qry->found_posts,
        'message' => 'ok',
    ];
    wp_reset_postdata();
else :

    // class='error-of-empty-result error-caf'
    do_action("caf_empty_result_error", $caf_empty_res);

    $response = [
        'status' => 201,
        'message' => 'Empty Results',
        'content' => '',
    ];
endif;
echo "</div>";
    ?>
    <style>
        .caf-builder-row-main {
            position: relative;
            display: flex;
            flex-direction: row;
            /* gap: 5px; */
            overflow: auto;
            align-items: center;
            box-sizing: border-box;
        }

        .caf-builder-column-main {
            flex: auto;
            box-sizing: border-box;
            overflow: auto;
        }

        .caf-builder-module-main {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-content: center;
            /* justify-content: center; */
            align-items: center;
            /* position: relative; */
            overflow: auto;
            box-sizing: border-box;
        }

        .caf-builder-module-main img {
            overflow: hidden;
        }

        .caf-builder-module-main.caf-module-excerpt {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
            /* -webkit-line-clamp: 1; */
        }

        .caf-builder-module-main.caf-module-button a.caf-read-more {
            text-decoration: none;
        }

        .caf-builder-post-layout-preview-wrapper {
            overflow: auto;
            height: calc(100% - 0px);
            width: 100%;
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-content: flex-start;
            justify-content: center;
            padding: 20px 0 65px;
            box-sizing: border-box;
        }
    </style>
   