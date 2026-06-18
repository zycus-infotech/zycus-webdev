<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
include TC_CAF_PRO_PATH . 'includes/query-variables.php';
$filter_data = '';
$extra_data = '';
$close_toggle = 'false';
if (get_option($caf_filter_layout)) {
    $all_data = get_option($caf_filter_layout);
    // echo "<pre>";
    // print_r($all_data);
    // echo "</pre>";
    $filter_data = $all_data['filter_layout'];
    $extra_data = $all_data['extra_data'];

    $footerData = $extra_data->footerSlider;
}
function validateTerm($taxonomy, $id)
{
    $terms = get_terms(array(
        'taxonomy'   => $taxonomy,
        'hide_empty' => false, // Set to true if you want to hide empty terms
    ));
    $term_ids = array();

    if (!empty($terms) && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            // Add the ID of each term to the $term_ids array
            $term_ids[] = $term->term_id;
        }
    }
    if (!empty($term_ids)) {
        return in_array($id, $term_ids);
    }
    return false;
}
function UpperToLower($key)
{
    $result = preg_replace('/([A-Z])/', '-$1', $key);
    $result = strtolower($result);
    return ($result);
}
function generateMetaCSS($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->meta as $item => $value) {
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
                    $ar[] = $filter_item . ":" . $style->$state->desktop->meta->$item . ";";
                } else {
                    $ar[] = $filter_item . ":" . "url(" . $style->$state->desktop->meta->$item . ");";
                }
            }
        }
        foreach ($style->$state->$device->meta as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->meta->$item . ";";
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->meta->$item . ");";
            }
        }
    } else {
        foreach ($style->$state->$device->meta as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->meta->$item . ";";
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->meta->$item . ");";
            }
        }
    }

    return implode(" ", $ar);
}
function generateMetaStyle($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->meta as $item => $value) {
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
                if ($item == "width") {
                    $ar[] = $filter_item . ":" . $style->$state->desktop->meta->$item . ";";
                }
            }
        }
        foreach ($style->$state->$device->meta as $item => $value) {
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
            if ($item == "width") {
                $ar[] = $filter_item . ":" . $style->$state->$device->meta->$item . ";";
            }
        }
    } else {
        foreach ($style->$state->$device->meta as $item => $value) {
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
            if ($item == "width") {
                $ar[] = $filter_item . ":" . $style->$state->$device->meta->$item . ";";
            } 
        }
    }

    return implode(" ", $ar);
}
function generateDropDownMetaStyle($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->meta as $item => $value) {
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
                if ($item == "width") {
                    $v = "padding:0 40px 0 0;";
                    if (str_contains($style->$state->desktop->meta->$item, '%')) {
                    $ar[] = $v;
                    }
                }
            }
        }
        foreach ($style->$state->$device->meta as $item => $value) {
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
            if ($item == "width") {
                $v = "padding:0 40px 0 0;";
                if (str_contains($style->$state->desktop->meta->$item, '%')) {
                $ar[] = $v;
                }
            }
        }
    } else {
        foreach ($style->$state->$device->meta as $item => $value) {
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
            if ($item == "width") {
                $v = "padding:0 40px 0 0;";
                if (str_contains($style->$state->desktop->meta->$item, '%')) {
                $ar[] = $v;
                }
            }
        }
    }
    // var_dump($ar);
    return implode(" ", $ar);
}
function generateHeaderCSS($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->header as $item => $value) {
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
                    $ar[] = $filter_item . ":" . $style->$state->desktop->header->$item . ";";
                } else {
                    $ar[] = $filter_item . ":" . "url(" . $style->$state->desktop->header->$item . ");";
                }
            }
        }
        foreach ($style->$state->$device->header as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->header->$item . ";"; // Changed "meta" to "header"
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->header->$item . ");"; // Changed "meta" to "header"
            }
        }
    } else {
        foreach ($style->$state->$device->header as $item => $value) { // Changed "meta" to "header"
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
                $ar[] = $filter_item . ":" . $style->$state->$device->header->$item . ";"; // Changed "meta" to "header"
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->header->$item . ");"; // Changed "meta" to "header"
            }
        }
    }

    return implode(" ", $ar);
}
function generateContainerCSS($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->container as $item => $value) {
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
                    if($item == "backgroundColor"){
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . " !important;"; 
                    }else{
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . ";"; 
                    }
                } else {
                    $ar[] = $filter_item . ":" . "url(" . $style->$state->desktop->container->$item . ");"; 
                }
            }
        }
        foreach ($style->$state->$device->container as $item => $value) { 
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
                if($item == "backgroundColor"){
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . " !important;"; 
                    }else{
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . ";"; 
                    }
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->container->$item . ");";
            }
        }
    } else {
        foreach ($style->$state->$device->container as $item => $value) { 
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
                if($item == "backgroundColor"){
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . " !important;"; 
                    }else{
                    $ar[] = $filter_item . ":" . $style->$state->desktop->container->$item . ";"; 
                    }
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->container->$item . ");"; 
            }
        }
    }

    return implode(" ", $ar);
}


function generateCSS($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop as $item => $value) {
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
                    $ar[] = $filter_item . ":" . $style->$state->desktop->$item . ";";
                } else {
                    $ar[] = $filter_item . ":" . "url(" . $style->$state->desktop->$item . ");";
                }
            }
        }
        foreach ($style->$state->$device as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->$item . ";";
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->$item . ");";
            }
        }
    } else {
        foreach ($style->$state->$device as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->$item . ";";
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->$item . ");";
            }
        }
    }

    return implode(" ", $ar);
}
function generateInputCSS($state, $device, $style)
{
    $ar = [];
    if ($device == 'mobile') {
        if ($state != 'hover') {
            foreach ($style->$state->desktop->input as $item => $value) {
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
                    $ar[] = $filter_item . ":" . $style->$state->desktop->input->$item . ";";
                } else {
                    $ar[] = $filter_item . ":" . "url(" . $style->$state->desktop->input->$item . ");";
                }
            }
        }
        foreach ($style->$state->$device->input as $item => $value) {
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
                $ar[] = $filter_item . ":" . $style->$state->$device->input->$item . ";"; // Changed "meta" to "header"
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->input->$item . ");"; // Changed "meta" to "header"
            }
        }
    } else {
        foreach ($style->$state->$device->input as $item => $value) { // Changed "meta" to "header"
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
                $ar[] = $filter_item . ":" . $style->$state->$device->input->$item . ";"; // Changed "meta" to "header"
            } else {
                $ar[] = $filter_item . ":" . "url(" . $style->$state->$device->input->$item . ");"; // Changed "meta" to "header"
            }
        }
    }

    return implode(" ", $ar);
}
?>
<script>  
    function generateSkinCSS(state,device,styleData) {
    const styles = {};
if (device == 'mobile') {
    if (state != 'hover') {
        Object.keys(styleData[state].desktop.meta).forEach((item) => {

            if (styles.hasOwnProperty(item)) {
                delete styles[item];
            }
            if (item !== "backgroundImage") {
                styles[item] = styleData[state].desktop.meta[item];
            }
        });
    } else {
        Object.keys(styleData['default'][device].meta).forEach((item) => {
            if (styles.hasOwnProperty(item)) {
                delete styles[item];
            }
            if (item !== "backgroundImage") {
                styles[item] = styleData['default'][device].meta[item];
            }
        });
    }
    Object.keys(styleData[state][device].meta).forEach((item) => {
        if (styles.hasOwnProperty(item)) {
            delete styles[item];
        }
        if (item !== "backgroundImage") {
            styles[item] = styleData[state][device].meta[item];
        }
    });
} else {
    if(state == 'hover'){
            Object.keys(styleData['default'][device].meta).forEach((item) => {
            if (styles.hasOwnProperty(item)) {
                delete styles[item];
            }
            if (item !== "backgroundImage") {
                styles[item] = styleData['default'][device].meta[item];
            }
            });
            Object.keys(styleData[state][device].meta).forEach((item) => {
                if (styles.hasOwnProperty(item)) {
                    delete styles[item];
                }
                if (item !== "backgroundImage") {
                    styles[item] = styleData[state][device].meta[item];
                }
            });
    }else{
    Object.keys(styleData[state][device].meta).forEach((item) => {
        if (styles.hasOwnProperty(item)) {
            delete styles[item];
        }
        if (item !== "backgroundImage") {
            styles[item] = styleData[state][device].meta[item];
        }
    });
    }
}
return styles;
}
function checkboxSkinsStyling(e, skin, filterType,settings,styleData,keysData) {
    let keysArray = keysData.split(',');
    let rowkey = keysArray[0];
    let columnKey = keysArray[1];
    let moduleKey = keysArray[2];
    if (settings.multiple_term == 'false') {
        const checkboxes = document.querySelectorAll('.caf-filter-row-'+rowkey+' .caf-filter-column-'+columnKey+' .caf-filter-module-'+moduleKey+' .caf-terms-list.' + filterType + ' .caf-taxo-input');
        checkboxes.forEach(function(cb) {
            if (cb.value != e.target.value) {
                cb.checked = false;
                let li = cb.closest('li');
                li.style = ''
            }
        });
    }
    let defaultColor = "";
    let hoverColor = "";
    var device = 'mobile';
    if (window.innerWidth > 500) {
        device = 'desktop';
    }
    const checkbox = e.target;
    const label = checkbox.parentNode;
    const li = checkbox.closest('li');
    const isChecked = checkbox.checked;

    if (device == 'mobile') {
        if (styleData['default'][device].meta?.color) {
            defaultColor = styleData['default'][device].meta?.color;
        } else {
            defaultColor = styleData['default']['desktop'].meta?.color;
        }
        if (styleData['hover'][device].meta?.color) {
            hoverColor = styleData['hover'][device].meta?.color;
        } else {
            if (styleData['default'][device].meta?.color) {
                hoverColor = styleData['default'][device].meta?.color;
            } else {
                hoverColor = styleData['hover']['desktop'].meta?.color;
            }
        }
    } else {
        defaultColor = styleData['default'][device].meta?.color;
        if (styleData['hover'][device].meta?.color) {
            hoverColor = styleData['hover'][device].meta?.color;
        }
    }
    if (isChecked && hoverColor != "") {
        checkbox.style.color = hoverColor;
        let cssProps = generateSkinCSS('hover', device,styleData);
        Object.assign(li.style, cssProps);
    } else if (isChecked && hoverColor == "" && defaultColor != "") {
        checkbox.style.color = defaultColor;
        let cssProps = generateSkinCSS('default', device,styleData);
        Object.assign(li.style, cssProps);
    } else {
        checkbox.style.color = '';
        li.style = ''
    }
}
function handleToggle(e,toggle_val){
    let $ = jQuery;
    if (toggle_val == 'true') {
    $(e).closest('.caf-builder-filter-module-main').find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').hide();
    $(e).closest('.caf-builder-filter-module-main').find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').show();
    $(e).closest('.caf-builder-filter-module-main').find('.caf-terms-list').hide();
    $(e).closest('.caf-builder-filter-module-main').find('.button-search.toggle').hide();
    } else {
    $(e).closest('.caf-builder-filter-module-main').find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').hide();
    $(e).closest('.caf-builder-filter-module-main').find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').show();
    $(e).closest('.caf-builder-filter-module-main').find('.caf-terms-list').show();
    $(e).closest('.caf-builder-filter-module-main').find('.button-search.toggle').show();
    }
}
/* start dropdown filter function */
function dropDownArrowToggle(e,module_settings){
    let $ = jQuery;
    let ul = $(e).closest(".caf-dropdown").find('ul.caf-term-sub-dropdown-ul');
    if (ul.hasClass('active')) {
        console.log('test')
        ul.removeClass('active');
        if (module_settings.dropdown_data?.icons.icon_switch == true) {
            if (module_settings.dropdown_data?.icons.inactive_icon != "") {
                var classname = '<i class="' + module_settings.dropdown_data?.icons.inactive_icon + '"></i>';
                $(e).closest(".caf-dropdown").find('span.selected-icon').html(classname);
            }
        }
    } else {
        ul.addClass('active');
        if (module_settings.dropdown_data?.icons.icon_switch == true) {
            if (module_settings.dropdown_data?.icons.active_icon != "") {
                var classname = '<i class="' + module_settings.dropdown_data?.icons.active_icon + '"></i>';
                $(e).closest(".caf-dropdown").find('span.selected-icon').html(classname);
            }
        }
    }
}
jQuery('body').on('click', '.caf-selected-term-main', function() {
    let settings = jQuery(this).attr('settings');
    dropDownArrowToggle(jQuery(this),JSON.parse(settings));
});
jQuery('body').on('click', 'li .caf-terms-list-item a', function(e) {

    e.preventDefault();
    let $ = jQuery;
    let styleData =  $(this).attr('style-data');
    let settings = $(this).attr('settings');
    let module_settings = JSON.parse(settings);
    let aTag = e.target;
    if (aTag.tagName.toLowerCase() !== 'a') {
    aTag = aTag.closest('a');
    }
    let innerData = aTag.innerHTML;
    $(this).closest(".caf-dropdown").find('.caf-selected-term-main').find('.result').html(innerData);
    $(this).closest("ul.caf-term-sub-dropdown-ul").removeClass('active');
    if (module_settings.dropdown_data?.icons.icon_switch == true) {
        if (module_settings.dropdown_data?.icons.inactive_icon != "") {
            var classname = '<i class="' + module_settings.dropdown_data?.icons.inactive_icon + '"></i>';
            $(this).closest(".caf-dropdown").find('.caf-selected-term-main').find('span.selected-icon').html(classname);
        }
    }
    $(this).closest(".caf-dropdown").find('a').each(function(index,at) {
        if (at.classList.contains("active")) {
            at.classList.remove("active");
            at.style = '';
        }
    });
        let defaultColor = "";
        let hoverColor = "";
        var device = 'mobile';
        if (window.innerWidth > 500) {
            device = 'desktop';
        }
        aTag.classList.add("active");
        let selected = $(this).closest(".caf-dropdown").find('.caf-selected-term-main');
        console.log()
        if (device == 'mobile') {
            if (styleData['default'][device].meta?.color) {
                defaultColor = styleData['default'][device].meta?.color;
            } else {
                defaultColor = styleData['default']['desktop'].meta?.color;
            }
            if (styleData['hover'][device].meta?.color) {
                hoverColor = styleData['hover'][device].meta?.color;
            } else {
                if (styleData['default'][device].meta?.color) {
                    hoverColor = styleData['default'][device].meta?.color;
                } else {
                    hoverColor = styleData['hover']['desktop'].meta?.color;
                }
            }
        } else {
            defaultColor = styleData['default'][device].meta?.color;
            if (styleData['hover'][device].meta?.color) {
                hoverColor = styleData['hover'][device].meta?.color;
            }
        }
        if (hoverColor) {
        let cssProps = generateSkinCSS('hover', device,styleData);
        console.log(cssProps);
        Object.assign(aTag.style, cssProps);
        //Object.assign(selected.style, cssProps);
        selected.css(cssProps);
        } else if (!hoverColor && defaultColor) {
        let cssProps = generateSkinCSS('default', device,styleData);
        Object.assign(selected[0].style, cssProps);
        //Object.assign(aTag.style, cssProps);
            selected.css(cssProps);
        } else {
        aTag.style = '';
        }
});  
/* end dropdown filter function */
</script>
<div id="<?php echo $caf_filter_layout; ?>" class='caf-builder-filter-layout data-target-div<?php echo esc_attr($b) . " " . esc_attr($flsr); ?>' style="background:<?php echo $extra_data->bg_color; ?>">
    <div class="caf-builder-filter-layout-preview" style="width:<?php echo $footerData->value . $footerData->suffix; ?>">
        <?php
        if (!is_array($filter_data)) {
            return;
        }
        foreach ($filter_data as $rowkey => $row) {
            $rowStyle =  $row->style;
            $rowSettings = $row->settings;
            $row_custom_class = "";
            if (property_exists($rowSettings, 'custom_class') && $rowSettings->custom_class != "") {
                $row_custom_class = $rowSettings->custom_class;
            }
            echo "<div class='caf-builder-filter-row caf-builder-filter-row-main caf-filter-row-" . $rowkey . " " . $row_custom_class . "' >";
            foreach ($row->data as $columnKey => $column) {
                $columnStyle =  $column->style;
                $columnSettings = $column->settings;
                $col_custom_class = "";
                if (property_exists($columnSettings, 'custom_class') && $columnSettings->custom_class != "") {
                    $col_custom_class = $columnSettings->custom_class;
                }
                echo "<div class='caf-builder-filter-column caf-builder-filter-column-main caf-filter-column-" . $columnKey . " " . $col_custom_class . "'>";
                foreach ($column->data as $moduleKey => $module) {
                    $modulSettings = $module->settings;
                    $moduleStyle =  $module->style;
                    $module_custom_class = "";
                    if (property_exists($modulSettings, 'custom_class') && $modulSettings->custom_class != "") {
                        $module_custom_class = $modulSettings->custom_class;
                    }
                    echo "<div class='caf-builder-filter-module-main caf-filter-module-$moduleKey  caf-filter-module-title-$module->key  $module_custom_class'>";
                    if ($module->key == 'checkbox_filter') {
                        $post_type = $modulSettings->post_type;
                        $taxonomy_data = $modulSettings->taxonomy_data;
                        $label = $modulSettings->label;
                        $enable_toggle = $modulSettings->enable_toggle;
                        $close_toggle = $modulSettings->close_toggle;
                        $data_source = $modulSettings->data_source;
                        $modulSettingsJson = json_encode($modulSettings);
                        $moduleStyleJson = json_encode($moduleStyle);
                        $keysString = implode(',', [$rowkey, $columnKey, $moduleKey]);
                        if ($label->is_label == 'true') {
                            echo '<div class="caf-filter-label-common label-header">
                            <div class="caf-builder-custom-filed-label">';

                            if ($label->icons->icon != "") {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->icons->position == 'before-label') {
                                    echo '<span class="caf-builder-before-label before-common ' . $label->icons->icon . '"></span>';
                                }
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                if ($label->icons->position == 'after-label') {
                                    echo '<span class="caf-builder-before-label after-common ' . $label->icons->icon . '"></span>';
                                }
                                echo '</div>';
                            } else {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                echo '</div>';
                            }
                            echo '</div>';
                            echo '<div class="caf-builder-filter-toggle-icon">';
                                ?>
                            <span class="label-icon-common up" toggle-value="true"><i class="fas fa-chevron-up"></i></span>
                            <?php
                            ?>
                            <span class="label-icon-common down" toggle-value="false"><i class="fas fa-chevron-down"></i></span>
                            <?php
                            echo '</div>';
                            echo '</div>';
                        }
                       
                        if ($data_source == 'taxonomy') {
                            if (count($modulSettings->taxonomy_data) > 0) {
                                    echo '<ul class="caf-terms-list checkbox">';
                                    foreach ($modulSettings->taxonomy_data as $taxonomy) {
                                        if (count($taxonomy->term_data) > 0) {
                                            foreach ($taxonomy->term_data as $termKey => $term) {
                                                $preDefine = "false";
                                                if (property_exists($term, 'predefine')) {
                                                    $preDefine = $term->predefine;
                                                }
                                                $valid = validateTerm($taxonomy->key, $term->key);
                                                if ($valid === true) {
                                                    if ($modulSettings->skins->checkbox == 'checkbox_skin1') {
                                                        echo "<div class='caf-fl-droppable-div' style='display:flex;flex-wrap:wrap;'>";
                                                        echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                                        echo "<label class='caf-taxo-checkbox-main' >";
                                                        ?>
                                                        <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />

                                                        <?php
                                                        if ($term->icons) {

                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo $term->value;
                                                        if ($term->icons) {
                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo "</label>";
                                                        echo "</li>";
                                                        if (count($term->children_data) > 0) {
                                                            echo '<ul class="children">';
                                                            foreach ($term->children_data as $childKey => $child) {
                                                                $preDefine = "false";
                                                                if (property_exists($term, 'predefine')) {
                                                                    $preDefine = $child->predefine;
                                                                }
                                                                $valid_child = validateTerm($taxonomy->key, $child->key);
                                                                if ($valid_child === true) {
                                                                    echo '<li class="caf-terms-list-item" key=' . $childKey . ' predefine=' . $preDefine . '>';
                                                                    echo "<label class='caf-taxo-checkbox-main' >";
                                                        ?>
                                                                    <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $child->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />
                                                        <?php
                                                                    if ($child->icons) {

                                                                        if (property_exists($child->icons, 'icon')) {
                                                                            if ($child->icons->icon != "" && $child->icons->position == 'before') {
                                                                                $icon = $child->icons->icon;
                                                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                            }
                                                                        }
                                                                    }
                                                                    echo $child->value;
                                                                    if ($child->icons) {
                                                                        if (property_exists($child->icons, 'icon')) {
                                                                            if ($child->icons->icon != "" && $child->icons->position == 'after') {
                                                                                $icon = $child->icons->icon;
                                                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                            }
                                                                        }
                                                                    }
                                                                    echo "</label>";
                                                                    echo "</li>";
                                                                }
                                                            }

                                                            echo '</ul>';
                                                        }
                                                        echo "</div>";
                                                    } else {
                                                        echo "<div class='caf-fl-droppable-div' style='display:flex;flex-wrap:wrap;'>";
                                                        echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                                        echo "<label class='caf-taxo-checkbox-main' >";
                                                        ?>
                                                        <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />

                                                        <?php
                                                        if ($term->icons) {

                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo $term->value;
                                                        if ($term->icons) {
                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo "</label>";
                                                        echo "</li>";
                                                        if (count($term->children_data) > 0) {
                                                            echo '<ul class="children">';
                                                            foreach ($term->children_data as $childKey => $child) {
                                                                $preDefine = "false";
                                                                if (property_exists($term, 'predefine')) {
                                                                    $preDefine = $child->predefine;
                                                                }
                                                                $valid_child = validateTerm($taxonomy->key, $child->key);
                                                                if ($valid_child === true) {
                                                                    echo '<li class="caf-terms-list-item" key=' . $childKey . ' predefine=' . $preDefine . '>';
                                                                    echo "<label class='caf-taxo-checkbox-main' >";
                                                                    ?>
                                                                    <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $child->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />
                                                                    <?php
                                                                    if ($child->icons) {

                                                                        if (property_exists($child->icons, 'icon')) {
                                                                            if ($child->icons->icon != "" && $child->icons->position == 'before') {
                                                                                $icon = $child->icons->icon;
                                                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                            }
                                                                        }
                                                                    }
                                                                    echo $child->value;
                                                                    if ($child->icons) {
                                                                        if (property_exists($child->icons, 'icon')) {
                                                                            if ($child->icons->icon != "" && $child->icons->position == 'after') {
                                                                                $icon = $child->icons->icon;
                                                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                            }
                                                                        }
                                                                    }
                                                                    echo "</label>";
                                                                    echo "</li>";
                                                                }
                                                            }
                                                            echo '</ul>';
                                                        }
                                                        echo "</div>";
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    echo "</ul>";    
                            }
                        } else {
                            if (count($modulSettings->custom_field_data->custom_field_value) > 0) {
                                    echo '<ul class="caf-terms-list checkbox custom-field">';
                                    foreach ($modulSettings->custom_field_data->custom_field_value as $termKey => $term) {
                                        $preDefine = "false";
                                        if (property_exists($term, 'predefine')) {
                                            $preDefine = $term->predefine;
                                        }
                                            if ($modulSettings->skins->checkbox == 'checkbox_skin1') {
                                                echo "<div class='caf-fl-droppable-div' style='display:flex;flex-wrap:wrap;'>";
                                                echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                                echo "<label class='caf-taxo-checkbox-main' >";
                                                ?>
                                                    <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />
                                                <?php
                                                if ($term->icons) {
                                                    if (property_exists($term->icons, 'icon')) {
                                                        if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                            $icon = $term->icons->icon;
                                                            echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                        }
                                                    }
                                                }
                                                echo $term->key;
                                                if ($term->icons) {
                                                    if (property_exists($term->icons, 'icon')) {
                                                        if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                            $icon = $term->icons->icon;
                                                            echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                        }
                                                    }
                                                }
                                                echo "</label>";
                                                echo "</li>";
                                                echo "</div>";
                                            }else{
                                                echo "<div class='caf-fl-droppable-div' style='display:flex;flex-wrap:wrap;'>";
                                                        echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                                        echo "<label class='caf-taxo-checkbox-main' >";
                                                        ?>
                                                        <input type="checkbox" class="caf-taxo-input  <?php echo $modulSettings->skins->checkbox; ?>" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','checkbox',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />

                                                        <?php
                                                        if ($term->icons) {

                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo $term->key;
                                                        if ($term->icons) {
                                                            if (property_exists($term->icons, 'icon')) {
                                                                if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                                    $icon = $term->icons->icon;
                                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                                }
                                                            }
                                                        }
                                                        echo "</label>";
                                                        echo "</li>";
                                                        echo "</div>";
                                            }
                                        
                                    }
                                    echo '</ul>';   
                            }
                        }
                            ?>
                            <script>
                                jQuery(document).ready(function($) {
                                    let rowKey = <?php echo json_encode($rowkey); ?>;
                                    let colKey = <?php echo json_encode($columnKey); ?>;
                                    let mdKey = <?php echo json_encode($moduleKey); ?>;
                                    let enable_toggle = <?php echo json_encode($modulSettings->enable_toggle); ?>;
                                    let close_toggle = <?php echo json_encode($modulSettings->close_toggle); ?>;
                                    let module_settings = <?php echo json_encode($modulSettings); ?>;
                                    if (enable_toggle == 'true') {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').show();
                                        if (close_toggle == 'true') {
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').hide();
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').show();
                                        } else {
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').hide();
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').show();

                                        }
                                    } else {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').hide();
                                    }
                                    if (close_toggle == 'false') {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').show();
                                    } else {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').hide();
                                    }
                                    $( "body" ).on( "click",'.caf-builder-filter-toggle-icon .label-icon-common ', function() {
                                    let toggle_val = $(this).attr('toggle-value');
                                    handleToggle($(this),toggle_val);
                                    });
                                    
                                });
                            </script>
                        <?php
                        /* start Module styling */
                        /*Meta  Styling*/
                        echo "<style>";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item{";
                            echo generateMetaCSS("default", 'desktop', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item:hover{";
                            echo generateMetaCSS("hover", 'desktop', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-fl-droppable-div{";
                            echo generateMetaStyle("default", 'desktop', $moduleStyle);
                            echo "}";
                            
                            /* Start Css For Mobile */
                            echo "@media screen and (max-width: 500px) {";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item{";
                            echo generateMetaCSS("default", 'mobile', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item:hover{";
                            echo generateMetaCSS("hover", 'mobile', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-fl-droppable-div{";
                            echo generateMetaStyle("default", 'mobile', $moduleStyle);
                            echo "}";
                            echo "}";
                    
                        /* End Css For Mobile */

                        /* Header Styling*/
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                            echo generateHeaderCSS("default", 'desktop', $moduleStyle);
                            echo "}";

                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                            echo generateHeaderCSS("hover", 'desktop', $moduleStyle);
                            echo "}";

                        /* Start Css For Mobile */
                            echo "@media screen and (max-width: 500px) {";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                            echo generateHeaderCSS("default", 'mobile', $moduleStyle);
                            echo "}";

                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                            echo generateHeaderCSS("hover", 'mobile', $moduleStyle);
                            echo "}";
                            echo "}";

                            /* Container Styling*/
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                            echo generateContainerCSS("default", 'desktop', $moduleStyle);
                            echo "}";

                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                            echo generateContainerCSS("hover", 'desktop', $moduleStyle);
                            echo "}";
                            /* Start Css For Mobile */
                            echo "@media screen and (max-width: 500px) {";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                            echo generateContainerCSS("default", 'mobile', $moduleStyle);
                            echo "}";

                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                            echo generateContainerCSS("hover", 'mobile', $moduleStyle);
                            echo "}";
                            echo "}";

                            echo "</style>"; 
                        /* End Module  styling */
                    }
                    if($module->key == 'dropdown_filter'){
                        $post_type = $modulSettings->post_type;
                        $taxonomy_data = $modulSettings->taxonomy_data;
                        $label = $modulSettings->label;
                        $enable_toggle = $modulSettings->enable_toggle;
                        $close_toggle = $modulSettings->close_toggle;
                        $data_source = $modulSettings->data_source;
                        $modulSettingsJson = json_encode($modulSettings);
                        $moduleStyleJson = json_encode($moduleStyle);
                        $keysString = implode(',', [$rowkey, $columnKey, $moduleKey]);
                        if ($label->is_label == 'true') {
                            echo '<div class="caf-filter-label-common label-header">
                            <div class="caf-builder-custom-filed-label">';

                            if ($label->icons->icon != "") {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->icons->position == 'before-label') {
                                    echo '<span class="caf-builder-before-label before-common ' . $label->icons->icon . '"></span>';
                                }
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                if ($label->icons->position == 'after-label') {
                                    echo '<span class="caf-builder-before-label after-common ' . $label->icons->icon . '"></span>';
                                }
                                echo '</div>';
                            } else {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                echo '</div>';
                            }
                            echo '</div>';
                            echo '<div class="caf-builder-filter-toggle-icon">';
                                ?>
                            <span class="label-icon-common up" toggle-value="true"><i class="fas fa-chevron-up"></i></span>
                            <?php
                            ?>
                            <span class="label-icon-common down" toggle-value="false"><i class="fas fa-chevron-down"></i></span>
                            <?php
                            echo '</div>';
                            echo '</div>';
                        }
                        if ($data_source == 'taxonomy') {
                            if(count($modulSettings->taxonomy_data)>0){
                            echo '<div class="caf-manage-dropdown-labels-filter-dropdown">';
                            echo '<ul class="caf-terms-list caf-dropdown">';
                            echo '<li class="caf-terms-list-item wrraper" value="all" >';
                            echo "<div class='caf-selected-term-main' settings='".htmlspecialchars($modulSettingsJson)."'>";
                            echo '<span key="all" class="result">';
                        if($modulSettings->dropdown_data->all_option->icons->visibility === true){
                            if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'before-option'){
                            $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                            echo "<i class='fa-solid $icon filter-before-icon'></i>";
                            }
                            if($modulSettings->dropdown_data->all_option->value !=''){
                                echo $modulSettings->dropdown_data->all_option->value;
                            }else{
                                echo "All";
                            }
                            if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'after-option'){
                                $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                echo "<i class='fa-solid $icon filter-after-icon'></i>";
                            }
                        }else{
                            if($modulSettings->dropdown_data->all_option->value !=''){
                                echo $modulSettings->dropdown_data->all_option->value;
                            }else{
                                echo "All";
                            }
                        }
                        echo '</span>';
                        echo '<span class="selected-icon">';
                        if ($modulSettings->dropdown_data->icons->icon_switch == true) {
                            if ($modulSettings->dropdown_data->icons->inactive_icon != "") {
                                echo "<i class='" . $modulSettings->dropdown_data->icons->inactive_icon . "'></i>";
                            }
                        }
                        echo "</span>";
                        echo '</div>';
                        echo "<ul class='caf-term-sub-dropdown-ul'>";
                        foreach ($modulSettings->taxonomy_data as $taxokey=> $taxonomy) {
                            if (count($taxonomy->term_data) > 0) {
                                if($taxokey == 0){
                                    echo "<div>";
                                    echo '<li class="caf-terms-list-item"  predefine="true">';
                                    echo "<a href='#' term-id='all' term-name='All' settings='".htmlspecialchars($modulSettingsJson)."' style-data='".htmlspecialchars($moduleStyleJson)."'>";
                                    if($modulSettings->dropdown_data->all_option->icons->visibility === true){
                                        if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'before-option'){
                                          $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                          echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                        }
                                          if($modulSettings->dropdown_data->all_option->value !=''){
                                              echo $modulSettings->dropdown_data->all_option->value;
                                          }else{
                                              echo "All";
                                          }
                                          if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'after-option'){
                                              $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                              echo "<i class='fa-solid $icon filter-after-icon'></i>";
                                            }
                                      }else{
                                          if($modulSettings->dropdown_data->all_option->value !=''){
                                              echo $modulSettings->dropdown_data->all_option->value;
                                          }else{
                                              echo "All";
                                          }
                                      }
                                    echo "</a>";
                                    echo "</li>";
                                    echo "</div>";
                                }
                                foreach ($taxonomy->term_data as $termKey => $term) {
                                    $preDefine = "false";
                                    if (property_exists($term, 'predefine')) {
                                        $preDefine = $term->predefine;
                                    }
                                    $valid = validateTerm($taxonomy->key, $term->key);
                                    if ($valid === true) {
                                        echo "<div>";
                                        echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                        echo "<a href='#' term-id='$term->key' term-name='$term->value' settings='".htmlspecialchars($modulSettingsJson)."' style-data='".htmlspecialchars($moduleStyleJson)."'>";
                                        if ($term->icons) {
                                            if (property_exists($term->icons, 'icon')) {
                                                if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                    $icon = $term->icons->icon;
                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                }
                                            }
                                        }
                                        echo $term->value;
                                        if ($term->icons) {
                                            if (property_exists($term->icons, 'icon')) {
                                                if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                    $icon = $term->icons->icon;
                                                    echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                }
                                            }
                                        }
                                        echo "</a>";
                                        echo "</li>";
                                        echo "</div>";
                                    }
                                }
                            }
                        }
                            echo "</ul>";
                            echo '</li>';
                            echo '</ul>';
                            echo '</div>';
                            }
                        }else{
                            echo '<div class="caf-manage-dropdown-labels-filter-dropdown">';
                        echo '<ul class="caf-terms-list caf-dropdown">';
                        echo '<li class="caf-terms-list-item wrraper" value="all" >';
                        echo "<div class='caf-selected-term-main' settings='".htmlspecialchars($modulSettingsJson)."'>";
                        echo '<span key="all" class="result">';
                        if($modulSettings->dropdown_data->all_option->icons->visibility === true){
                            if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'before-option'){
                            $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                            echo "<i class='fa-solid $icon filter-before-icon'></i>";
                            }
                            if($modulSettings->dropdown_data->all_option->value !=''){
                                echo $modulSettings->dropdown_data->all_option->value;
                            }else{
                                echo "All";
                            }
                            if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'after-option'){
                                $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                echo "<i class='fa-solid $icon filter-after-icon'></i>";
                                }
                        }else{
                            if($modulSettings->dropdown_data->all_option->value !=''){
                                echo $modulSettings->dropdown_data->all_option->value;
                            }else{
                                echo "All";
                            }
                        }
                        echo '</span>';
                        echo '<span class="selected-icon">';
                        if ($modulSettings->dropdown_data->icons->icon_switch == true) {
                            if ($modulSettings->dropdown_data->icons->inactive_icon != "") {
                                echo "<i class='" . $modulSettings->dropdown_data->icons->inactive_icon . "'></i>";
                            }
                        }
                        echo "</span>";
                        echo '</div>';
                        echo "<ul class='caf-term-sub-dropdown-ul'>";
                                    echo "<div>";
                                    echo '<li class="caf-terms-list-item"  predefine="true">';
                                    echo "<a href='#' term-id='all' term-name='All' settings='".htmlspecialchars($modulSettingsJson)."' style-data='".htmlspecialchars($moduleStyleJson)."'>";
                                    if($modulSettings->dropdown_data->all_option->icons->visibility === true){
                                        if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'before-option'){
                                          $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                          echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                        }
                                          if($modulSettings->dropdown_data->all_option->value !=''){
                                              echo $modulSettings->dropdown_data->all_option->value;
                                          }else{
                                              echo "All";
                                          }
                                          if($modulSettings->dropdown_data->all_option->icons->icon != '' && $modulSettings->dropdown_data->all_option->icons->position == 'after-option'){
                                              $icon = $modulSettings->dropdown_data->all_option->icons->icon;
                                              echo "<i class='fa-solid $icon filter-after-icon'></i>";
                                            }
                                      }else{
                                          if($modulSettings->dropdown_data->all_option->value !=''){
                                              echo $modulSettings->dropdown_data->all_option->value;
                                          }else{
                                              echo "All";
                                          }
                                      }
                                    echo "</a>";
                                    echo "</li>";
                                    foreach ($modulSettings->custom_field_data->custom_field_value as $termKey => $term) {
                                        $preDefine = "false";
                                        if (property_exists($term, 'predefine')) {
                                            $preDefine = $term->predefine;
                                        }
                                            echo '<li class="caf-terms-list-item" key=' . $termKey . ' predefine=' . $preDefine . '>';
                                            echo "<a href='#' term-id='$term->key' term-name='$term->key' settings='".htmlspecialchars($modulSettingsJson)."' style-data='".htmlspecialchars($moduleStyleJson)."'>";
                                            if ($term->icons) {
                                                if (property_exists($term->icons, 'icon')) {
                                                    if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                        $icon = $term->icons->icon;
                                                        echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                    }
                                                }
                                            }
                                            echo $term->key;
                                            if ($term->icons) {
                                                if (property_exists($term->icons, 'icon')) {
                                                    if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                        $icon = $term->icons->icon;
                                                        echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                    }
                                                }
                                            }
                                            echo "</a>";
                                            echo "</li>";
                                           
                                    }
                                    echo "</div>";
                                    echo "</ul>";
                            echo '</li>';
                            echo '</ul>';
                            echo '</div>';
                        }
                        ?>
                        <script>
                        jQuery(document).ready(function($) {
                            let rowKey = <?php echo json_encode($rowkey); ?>;
                            let colKey = <?php echo json_encode($columnKey); ?>;
                            let mdKey = <?php echo json_encode($moduleKey); ?>;
                            let enable_toggle = <?php echo json_encode($modulSettings->enable_toggle); ?>;
                            let close_toggle = <?php echo json_encode($modulSettings->close_toggle); ?>;
                            let module_settings = <?php echo json_encode($modulSettings); ?>;
                            if (enable_toggle == 'true') {
                                $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').show();
                                if (close_toggle == 'true') {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').hide();
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').show();
                                } else {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').hide();
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').show();

                                }
                            } else {
                                $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').hide();
                            }
                            if (close_toggle == 'false') {
                                $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').show();
                            } else {
                                $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').hide();
                            }

                            $( "body" ).on( "click",'.caf-builder-filter-toggle-icon .label-icon-common ', function() {
                                    let toggle_val = $(this).attr('toggle-value');
                                    handleToggle($(this),toggle_val);
                            });

                            });
                             
                        </script>
                        <?php
                        echo "<style>";
                            /* Meta Styling*/
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item a{";
                            echo generateMetaCSS("default", 'desktop', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item a:hover{";
                            echo generateMetaCSS("hover", 'desktop', $moduleStyle);
                            echo "}";
                            if(generateMetaCSS("hover", 'desktop', $moduleStyle) == "" ){ 
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-terms-list-item.wrraper .caf-selected-term-main{";
                                echo generateMetaCSS("default", 'desktop', $moduleStyle);
                                echo "}";
                            }else{
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-terms-list-item.wrraper .caf-selected-term-main{";
                                echo generateMetaCSS("hover", 'desktop', $moduleStyle);
                                echo "}";
                            }
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-manage-dropdown-labels-filter-dropdown{";
                            //echo generateDropDownMetaStyle("default", 'desktop', $moduleStyle);
                            echo "}";
                            /* Start Css For Mobile */
                            echo "@media screen and (max-width: 500px) {";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item a{";
                            echo generateMetaCSS("default", 'mobile', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item a:hover{";
                            echo generateMetaCSS("hover", 'mobile', $moduleStyle);
                            echo "}";
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-manage-dropdown-labels-filter-dropdown{";
                            //echo generateDropDownMetaStyle("default", 'mobile', $moduleStyle);
                            echo "}";
                            if(generateMetaCSS("hover", 'desktop', $moduleStyle) == "" ){ 
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-terms-list-item.wrraper .caf-selected-term-main{";
                            echo generateMetaCSS("default", 'mobile', $moduleStyle);
                            echo "}";
                            }else{
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-terms-list-item.wrraper .caf-selected-term-main{";
                            echo generateMetaCSS("hover", 'mobile', $moduleStyle);
                            echo "}";
                            }
                            echo "}";
                        /* End Css For Mobile */
                            /* End Meta Styling*/

                            /* Header Styling*/
                            echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                                echo generateHeaderCSS("default", 'desktop', $moduleStyle);
                                echo "}";
            
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                                echo generateHeaderCSS("hover", 'desktop', $moduleStyle);
                                echo "}";
            
                                /* Start Css For Mobile */
                                echo "@media screen and (max-width: 500px) {";
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                                echo generateHeaderCSS("default", 'mobile', $moduleStyle);
                                echo "}";
            
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                                echo generateHeaderCSS("hover", 'mobile', $moduleStyle);
                                echo "}";
                                echo "}";
            
                                /* Container Styling*/
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                echo generateContainerCSS("default", 'desktop', $moduleStyle);
                                echo "}";
            
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                echo generateContainerCSS("hover", 'desktop', $moduleStyle);
                                echo "}";
                                /* Start Css For Mobile */
                                echo "@media screen and (max-width: 500px) {";
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                echo generateContainerCSS("default", 'mobile', $moduleStyle);
                                echo "}";
            
                                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                echo generateContainerCSS("hover", 'mobile', $moduleStyle);
                                echo "}";
                                echo "}";    
                                echo "</style>";
                                /* End Module Style*/
                    }
                    if($module->key == 'button_filter'){
                        $post_type = $modulSettings->post_type;
                        $taxonomy_data = $modulSettings->taxonomy_data;
                        $label = $modulSettings->label;
                        $enable_toggle = $modulSettings->enable_toggle;
                        $close_toggle = $modulSettings->close_toggle;
                        $data_source = $modulSettings->data_source;
                        $modulSettingsJson = json_encode($modulSettings);
                        $moduleStyleJson = json_encode($moduleStyle);
                        $keysString = implode(',', [$rowkey, $columnKey, $moduleKey]);
                        if ($label->is_label == 'true') {
                            echo '<div class="caf-filter-label-common label-header">
                            <div class="caf-builder-custom-filed-label">';
                            if ($label->icons->icon != "") {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->icons->position == 'before-label') {
                                    echo '<span class="caf-builder-before-label before-common ' . $label->icons->icon . '"></span>';
                                }
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                if ($label->icons->position == 'after-label') {
                                    echo '<span class="caf-builder-before-label after-common ' . $label->icons->icon . '"></span>';
                                }
                                echo '</div>';
                            } else {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                echo '</div>';
                            }
                            echo '</div>';
                            echo '<div class="caf-builder-filter-toggle-icon">';
                                ?>
                            <span class="label-icon-common up" toggle-value="true"><i class="fas fa-chevron-up"></i></span>
                            <?php
                            ?>
                            <span class="label-icon-common down" toggle-value="false"><i class="fas fa-chevron-down"></i></span>
                            <?php
                            echo '</div>';
                            echo '</div>';
                        }
                        if ($data_source == 'taxonomy') {
                            echo "<ul class='caf-terms-list caf-button'>";
                            if(count($modulSettings->taxonomy_data)>0){
                            foreach ($modulSettings->taxonomy_data as $taxokey=> $taxonomy) {
                                if (count($taxonomy->term_data) > 0) {
                                    foreach ($taxonomy->term_data as $termKey => $term) {
                                        $preDefine = "false";
                                        if (property_exists($term, 'predefine')) {
                                            $preDefine = $term->predefine;
                                        }
                                        $valid = validateTerm($taxonomy->key, $term->key);
                                        if ($valid === true) {
                                            echo "<div class='caf-fl-droppable-div' style='display: flex;flex-wrap: wrap;'>";
                                            echo '<li class="caf-terms-list-item">';
                                            echo "<label  class='caf-taxo-button-main' style='display:flex;align-items:center;' predefine='$preDefine'>";
                                            ?>
                                            <input type="checkbox" class="caf-taxo-input button" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','button',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />
                                            <?php
                                               if ($term->icons) {
                                                if (property_exists($term->icons, 'icon')) {
                                                    if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                        $icon = $term->icons->icon;
                                                        echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                    }
                                                }
                                            }
                                            echo $term->value;
                                            if ($term->icons) {
                                                if (property_exists($term->icons, 'icon')) {
                                                    if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                        $icon = $term->icons->icon;
                                                        echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                                    }
                                                }
                                            }
                                            echo "</label>";
                                            echo "</li>";
                                            echo "</div>";
                                        }
                                    }
                                }
                            }
                            echo "</ul>";
                        }
                        }else{
                            if(count($modulSettings->custom_field_data->custom_field_value)>0){
                                echo "<ul class='caf-terms-list caf-button'>";
                                foreach ($modulSettings->custom_field_data->custom_field_value as $termKey => $term) {
                                $preDefine = "false";
                                if (property_exists($term, 'predefine')) {
                                    $preDefine = $term->predefine;
                                }
                                    echo "<div class='caf-fl-droppable-div' style='display: flex;flex-wrap: wrap;'>";
                                    echo '<li class="caf-terms-list-item">';
                                    echo "<label  class='caf-taxo-button-main' style='display:flex;align-items:center;' predefine='$preDefine'>";
                                    ?>
                                    <input type="checkbox" class="caf-taxo-input button" value="<?php echo $term->key; ?>" onchange="checkboxSkinsStyling(event,'<?php echo $modulSettings->skins->checkbox; ?>','button',<?php echo htmlspecialchars($modulSettingsJson); ?>,<?php echo htmlspecialchars($moduleStyleJson);?>,'<?php echo $keysString ;?>')" />
                                    <?php
                                       if ($term->icons) {
                                        if (property_exists($term->icons, 'icon')) {
                                            if ($term->icons->icon != "" && $term->icons->position == 'before') {
                                                $icon = $term->icons->icon;
                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                            }
                                        }
                                    }
                                    echo $term->key;
                                    if ($term->icons) {
                                        if (property_exists($term->icons, 'icon')) {
                                            if ($term->icons->icon != "" && $term->icons->position == 'after') {
                                                $icon = $term->icons->icon;
                                                echo "<i class='fa-solid $icon filter-before-icon'></i>";
                                            }
                                        }
                                    }
                                    echo "</label>";
                                    echo "</li>";
                                    echo "</div>";
                                }
                            echo "</ul>";
                            }
                        }

                        ?>
                            <script>
                                jQuery(document).ready(function($) {
                                    let rowKey = <?php echo json_encode($rowkey); ?>;
                                    let colKey = <?php echo json_encode($columnKey); ?>;
                                    let mdKey = <?php echo json_encode($moduleKey); ?>;
                                    let enable_toggle = <?php echo json_encode($modulSettings->enable_toggle); ?>;
                                    let close_toggle = <?php echo json_encode($modulSettings->close_toggle); ?>;
                                    let module_settings = <?php echo json_encode($modulSettings); ?>;
                                    if (enable_toggle == 'true') {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').show();
                                        if (close_toggle == 'true') {
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').hide();
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').show();
                                        } else {
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').hide();
                                            $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').show();

                                        }
                                    } else {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').hide();
                                    }
                                    if (close_toggle == 'false') {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').show();
                                    } else {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').hide();
                                    }
                                    $( "body" ).on( "click",'.caf-builder-filter-toggle-icon .label-icon-common ', function() {
                                    let toggle_val = $(this).attr('toggle-value');
                                    handleToggle($(this),toggle_val);
                                    });
                                    
                                });
                                </script>
                                <?php
                                /* start Module styling */
                                /*Meta  Styling*/
                                echo "<style>";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item{";
                                    echo generateMetaCSS("default", 'desktop', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item:hover{";
                                    echo generateMetaCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-fl-droppable-div{";
                                    echo generateMetaStyle("default", 'desktop', $moduleStyle);
                                    echo "}";
                                    
                                    /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item{";
                                    echo generateMetaCSS("default", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-terms-list-item:hover{";
                                    echo generateMetaCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey ." .caf-fl-droppable-div{";
                                    echo generateMetaStyle("default", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";
                            
                                /* End Css For Mobile */

                                /* Header Styling*/
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                                    echo generateHeaderCSS("default", 'desktop', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                                    echo generateHeaderCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";

                                /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common {";
                                    echo generateHeaderCSS("default", 'mobile', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common:hover{";
                                    echo generateHeaderCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";

                                    /* Container Styling*/
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                    echo generateContainerCSS("default", 'desktop', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                    echo generateContainerCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";
                                    /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                    echo generateContainerCSS("default", 'mobile', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                    echo generateContainerCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";

                                    echo "</style>"; 
                                /* End Module  styling */

                    }
                    if($module->key == 'search'){
                        $label = $modulSettings->label;
                        $enable_toggle = $modulSettings->enable_toggle;
                        $close_toggle = $modulSettings->close_toggle;
                        $modulSettingsJson = json_encode($modulSettings);
                        $moduleStyleJson = json_encode($moduleStyle);
                        $keysString = implode(',', [$rowkey, $columnKey, $moduleKey]);
                        if ($label->is_label == 'true') {
                            echo '<div class="caf-filter-label-common label-header">
                            <div class="caf-builder-custom-filed-label">';
                            if ($label->icons->icon != "") {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->icons->position == 'before-label') {
                                    echo '<span class="caf-builder-before-label before-common ' . $label->icons->icon . '"></span>';
                                }
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                if ($label->icons->position == 'after-label') {
                                    echo '<span class="caf-builder-before-label after-common ' . $label->icons->icon . '"></span>';
                                }
                                echo '</div>';
                            } else {
                                echo '<div class="caf-builder-custom-filed-label-inner">';
                                if ($label->value != "") {
                                    echo $label->value;
                                } else {
                                    echo "Label";
                                }
                                echo '</div>';
                            }
                            echo '</div>';
                            echo '<div class="caf-builder-filter-toggle-icon">';
                                ?>
                            <span class="label-icon-common up" toggle-value="true"><i class="fas fa-chevron-up"></i></span>
                            <?php
                            ?>
                            <span class="label-icon-common down" toggle-value="false"><i class="fas fa-chevron-down"></i></span>
                            <?php
                            echo '</div>';
                            echo '</div>';
                        }
                        if($modulSettings->button_type == 'button'){
                            echo '<div class="caf-filter-module-search-output button-search toggle">';
                            ?>
                            <input type="text" placeholder="<?php echo $modulSettings->search_placeholder != '' ? $modulSettings->search_placeholder : 'Search'; ?>" class="input-field"/>
                            <button class="search-btn"><?php echo $modulSettings->search_label != '' ? $modulSettings->search_label : "Search" ?></button>
                            <?php 
                            echo '</div>';
                        }else{
                            echo '<div class="caf-filter-module-search-output icon-search button-search toggle">';
                            ?>
                             <input type="text" placeholder="<?php echo $modulSettings->search_placeholder != '' ? $modulSettings->search_placeholder : 'Search'; ?>" class="input-field"/>
                                <span class="search-btn icon">
                                    <i class="fas fa-search"></i>
                                </span>
                                <?php
                            echo "</div>";
                        }
                        ?>
                        <script>
                            jQuery(document).ready(function($) {
                                let rowKey = <?php echo json_encode($rowkey); ?>;
                                let colKey = <?php echo json_encode($columnKey); ?>;
                                let mdKey = <?php echo json_encode($moduleKey); ?>;
                                let enable_toggle = <?php echo json_encode($modulSettings->enable_toggle); ?>;
                                let close_toggle = <?php echo json_encode($modulSettings->close_toggle); ?>;
                                let module_settings = <?php echo json_encode($modulSettings); ?>;
                                if (enable_toggle == 'true') {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').show();
                                    if (close_toggle == 'true') {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').hide();
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').show();
                                    } else {
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.down').hide();
                                        $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').find('.label-icon-common.up').show();

                                    }
                                } else {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-builder-filter-toggle-icon').hide();
                                }
                                if (close_toggle == 'false') {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').show();
                                } else {
                                    $('.caf-filter-row-' + rowKey).find('.caf-filter-column-' + colKey).find('.caf-filter-module-' + mdKey).find('.caf-terms-list').hide();
                                }
                                $( "body" ).on( "click",'.caf-builder-filter-toggle-icon .label-icon-common ', function() {
                                let toggle_val = $(this).attr('toggle-value');
                                handleToggle($(this),toggle_val);
                                });
                                
                            });
                            </script>
                            <?php
                        /* start Module styling */
                                /*Meta  Styling*/
                                echo "<style>";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .search-btn{";
                                    echo generateMetaCSS("default", 'desktop', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .search-btn:hover{";
                                    echo generateMetaCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";
                                    
                                    /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .search-btn{";
                                    echo generateMetaCSS("default", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .search-btn:hover{";
                                    echo generateMetaCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";
                            
                                /* End Css For Mobile */

                                /* start Input Styling*/
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .input-field {";
                                    echo generateInputCSS("default", 'desktop', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .input-field:hover{";
                                    echo generateInputCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";

                                /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .input-field {";
                                    echo generateInputCSS("default", 'mobile', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .input-field:hover{";
                                    echo generateInputCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";
                                    /* end Input Styling*/
                                    /*start for header */
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common.label-header {";
                                    echo generateHeaderCSS("default", 'desktop', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common.label-header:hover{";
                                    echo generateHeaderCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";

                                /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common.label-header {";
                                    echo generateHeaderCSS("default", 'mobile', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " .caf-filter-label-common.label-header:hover{";
                                    echo generateHeaderCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";
                                    /*end for header */
                                    /* Container Styling*/
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                    echo generateContainerCSS("default", 'desktop', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                    echo generateContainerCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";
                                    /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . " {";
                                    echo generateContainerCSS("default", 'mobile', $moduleStyle);
                                    echo "}";

                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover {";
                                    echo generateContainerCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";

                                    echo "</style>"; 
                                /* End Module  styling */
                    }
                    if($module->key =='reset'){
                        $iconsArray = (array)$modulSettings->icons;
                        $iconsCount = count($iconsArray);
                        if(($iconsCount > 0) && $modulSettings->icons->icon !=""){
                            echo '<div class="caf-builder-custom-filed-label">';
                            if($modulSettings->icons->position == 'before-reset'){
                                $icon = $modulSettings->icons->icon;
                                echo "<span class='caf-builder-before-label reset-icon-common  $icon'></span>";
                            }
                            echo $modulSettings->reset_label;
                            if($modulSettings->icons->position == 'after-reset'){
                                $icon = $modulSettings->icons->icon;
                                echo "<span class='caf-builder-after-label reset-icon-common  $icon'></span>";
                            }
                            echo '</div>';
                        }else{
                            echo '<div class="caf-builder-custom-filed-label">';
                            echo $modulSettings->reset_label;
                            echo '</div>';
                        }

                        /* start Module styling */
                                /*Meta  Styling*/
                                echo "<style>";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . "{";
                                    echo generateContainerCSS("default", 'desktop', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover{";
                                    echo generateContainerCSS("hover", 'desktop', $moduleStyle);
                                    echo "}";
                                    
                                    /* Start Css For Mobile */
                                    echo "@media screen and (max-width: 500px) {";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . "{";
                                    echo generateContainerCSS("default", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " .caf-filter-module-" . $moduleKey . ":hover{";
                                    echo generateContainerCSS("hover", 'mobile', $moduleStyle);
                                    echo "}";
                                    echo "}";
                                    echo "</style>";
                                /* End Css For Mobile */
                    }
                    echo "</div>";
                }
                /* start Column styling */
                echo "<style>";
                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . "{";
                echo generateCSS("default", 'desktop', $columnStyle);
                echo "}";

                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . ":hover {";
                echo generateCSS("hover", 'desktop', $columnStyle);
                echo "}";
                /* Start Css For Mobile */
                echo "@media screen and (max-width: 500px) {";
                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . " {";
                echo generateCSS("default", 'mobile', $columnStyle);
                echo "}";

                echo ".caf-filter-row-" . $rowkey . " .caf-filter-column-" . $columnKey . ":hover {";
                echo generateCSS("hover", 'mobile', $columnStyle);
                echo "}";
                echo "}";
                /* End Css For Mobile */
                echo "</style>";

                /* End Column  styling */

                echo "</div>";
            }
            /* start Row styling */
            echo "<style>";
            echo ".caf-filter-row-" . $rowkey . "{";
            echo generateCSS("default", 'desktop', $rowStyle);
            echo "}";

            echo ".caf-filter-row-" . $rowkey . ":hover {";
            echo generateCSS("hover", 'desktop', $rowStyle);
            echo "}";
            /* Start Css For Mobile */
            echo "@media screen and (max-width: 500px) {";
            echo ".caf-filter-row-" . $rowkey . "{";
            echo generateCSS("default", 'mobile', $rowStyle);
            echo "}";

            echo ".caf-filter-row-" . $rowkey . ":hover {";
            echo generateCSS("hover", 'mobile', $rowStyle);
            echo "}";
            echo "}";
            /* End Css For Mobile */
            echo "</style>";

            /* End Row  styling */
            echo "</div>";
            }
            ?>
            <style>
                .caf-builder-filter-layout {
                    width: 100%;
                    position: relative;
                }

                .caf-builder-filter-row-main {
                    position: relative;
                    display: flex;
                    flex-direction: row;
                    overflow: auto;
                    align-items: center;
                    box-sizing: border-box;
                }

                .caf-builder-filter-column-main {
                    flex: auto;
                    box-sizing: border-box;
                    overflow: auto;
                }

                .caf-builder-filter-module-main {
                    display: flex;
                    /* gap: 1rem; */
                    flex-wrap: wrap;
                    border: none;
                    background-color: #ffffff !important;
                    box-sizing: border-box;
                }

                .caf-builder-filter-module-main .caf-filter-label-common.label-header {
                    display: flex;
                    justify-content: space-between;
                    width: 100%;
                }

                .caf-builder-custom-filed-label-inner .before-common {
                    margin-right: 5px;
                }

                .caf-builder-filter-module-main .caf-filter-label-common.label-header span.label-icon-common {
                    padding: 0 7px;
                }

                .caf-builder-filter-module-main ul.caf-terms-list {
                    display: flex;
                    /* gap: 1rem; */
                    flex-wrap: wrap;
                    border: none;
                    background-color: transparent !important;
                    padding: 0;
                    width: 100%;
                    box-sizing: border-box;
                    margin: 0;
                }

                .caf-builder-filter-module-main ul.caf-terms-list li.caf-terms-list-item {
                    list-style: none;
                    /* margin-bottom: 15px; */
                }

                .caf-builder-filter-module-main .caf-terms-list .caf-taxo-checkbox-main {
                    display: flex;
                    /* align-items: center; */
                    cursor: pointer;
                }

                .caf-terms-list.checkbox .caf-taxo-checkbox-main input.checkbox_skin1,
                .caf-terms-list.checkbox .caf-taxo-checkbox-main input.checkbox_skin2 {
                    margin-top: 3px;
                }

                .caf-terms-list.checkbox .caf-taxo-checkbox-main input.checkbox_skin1,
                .caf-terms-list.checkbox .caf-taxo-checkbox-main input.checkbox_skin2 {
                    position: relative;
                }

                .caf-terms-list.checkbox .caf-taxo-input {
                    width: 15px;
                    height: 15px;
                    padding: 0;
                    margin: 0;
                    margin-right: 10px;
                    border: 1px solid #333;
                    border-radius: 0;
                    -webkit-appearance: none;
                    -o-appearance: none;
                    appearance: none;
                    background: transparent;
                    position: relative;
                    cursor: pointer;
                }

                .caf-terms-list .caf-taxo-checkbox-main input.checkbox_skin1:checked::before {
                    content: "\2714";
                    top: -2px;
                    bottom: 0;
                    position: absolute;
                    left: 2px;
                    font-size: 12px;
                }

                .caf-terms-list .caf-taxo-checkbox-main input.checkbox_skin2:checked::before {
                    content: "\2714";
                    top: -3px;
                    bottom: 0;
                    position: absolute;
                    left: 5px;
                    font-size: 16px;
                }

                .caf-terms-list .caf-taxo-checkbox-main input.checkbox_skin2 {
                    border: none;
                    outline: none;
                    box-shadow: 0 0 0 transparent;
                }

                .caf-builder-filter-layout {
                    width: 100%;
                    position: relative;
                    overflow: auto;
                    width: 100%;
                    display: flex;
                    flex-direction: row;
                    flex-wrap: wrap;
                    align-content: flex-start;
                    justify-content: center;
                    padding: 20px 0 65px;
                    box-sizing: border-box;
                }

                .caf-builder-filter-layout-preview {
                    position: relative;
                }

                .filter-before-icon {
                    padding-right: 4px;
                    margin-top: 3px;
                }

                .caf-builder-filter-module-main .caf-terms-list ul.children {
                    padding: 0;
                    margin-left: 20px;
                    display: block !important;
                }

                .caf-manage-dropdown-labels-filter-dropdown {
                    display: flex;
                    flex-direction: column;
                    flex-wrap: nowrap;
                    align-content: center;
                    justify-content: center;
                    /* padding-bottom: 8px; */
                    width: 100%;
                }

                .caf-terms-list.caf-dropdown li.caf-terms-list-item {
                    width: 100%;
                }

                .caf-selected-term-main {
                    display: flex;
                    justify-content: space-between;
                    cursor: pointer;
                    margin: 0 !important;
                    box-sizing: border-box;
                }

                .caf-selected-term-main span.selected-icon {
                    margin: 0 10px;
                }

                .caf-terms-list.caf-dropdown li.caf-terms-list-item {
                    width: 100%;
                }

                .caf-terms-list.caf-dropdown li.caf-terms-list-item a {
                    display: block;
                    text-decoration: none;
                    box-sizing: border-box;
                }

                .filter-before-icon {
                    padding-right: 4px;
                }

                .filter-after-icon {
                    padding-left: 4px;
                }

                .caf-term-sub-dropdown-ul {
                    display: none;
                    padding: 0;
                }

                .caf-term-sub-dropdown-ul.active {
                    /* margin-top: 15px; */
                    display: block;
                }
                .caf-terms-list.button .caf-taxo-button-main .caf-taxo-input {
                    display: none;
                }
                .caf-builder-filter-module-main ul.caf-terms-list.button {
                    /* gap: unset; */
                }
                .caf-filter-module-search-output {
                display: flex;
                width: 100%;
                }
                .caf-filter-module-search-output input.input-field{
                box-shadow: none;
                outline: none;
                line-height: unset;
                }
                .caf-builder-filter-module-main  .caf-filter-module-search-output.icon-search span.search-btn.icon {
                display: flex;
                justify-content: space-around;
                align-items: center;
                }
                .caf-builder-custom-filed-label .reset-icon-common {
                    margin: 0 5px;
                }
            </style>
        </div>
    </div>