<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

$pl_css = "";
$i = 0;
$options = '';
$extra_data = '';

if (get_option($caf_post_layout)) {
    $all_data = get_option($caf_post_layout);
    $options = $all_data['post_layout'];
    $extra_data = $all_data['extra_data'];
}

if (!is_array($options)) {
    return;
}
function PlUpperToLower($key)
{
    $result = preg_replace('/([A-Z])/', '-$1', $key);
    $result = strtolower($result);
    return ($result);
}
function generatePlModuleCSS($settings, $state, $style)
{
    $ar = [];
    foreach ($style->$state as $item => $value) {
        $filter_item = PlUpperToLower($item);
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
            if ($settings->background_image != 'post-img') {
                $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->$item) . ") !important;";
            }
        }
    }
    return implode(" ", $ar);
}
function generatePlCSS($settings,$state, $style)
{
    $ar = [];
    foreach ($style->$state as $item => $value) {
        $filter_item = PlUpperToLower($item);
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
            if ($settings->background_image != 'post-img') {
                $ar[] = $filter_item . ":" . "url(" . esc_url($style->$state->$item) . ") !important;";
            }
        }
    }
    return implode(" ", $ar);
}

function generatePlLabelCSS($state, $style)
{
    $ar = [];
    foreach ($style->$state->label as $item => $value) {
        $filter_item = PlUpperToLower($item);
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

function generatePlMetaCSS($state, $style)
{
    $ar = [];
    foreach ($style->$state->meta as $item => $value) {
        $filter_item = PlUpperToLower($item);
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
foreach ($options as $rowkey => $row) {
    foreach ($row->data as $columnKey => $column) {
        foreach ($column->data as $moduleKey => $module) {
            if (($module->key == "button" && property_exists($module->settings,'link') && property_exists($module->settings->link,'visibility') && $module->settings->link->visibility === true) || ($module->key == "title" && property_exists($module->settings,'link') && property_exists($module->settings->link,'visibility') && $module->settings->link->visibility === true)) {

                $pl_css.= ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey ."  a{";
                $pl_css.=  generatePlModuleCSS($module->settings, "default", $module->style);
                $pl_css.=  "}";

                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . "  a:hover{";
                $pl_css.=  generatePlModuleCSS($module->settings, "hover", $module->style);
                $pl_css.=  "}";
            } else if ($module->key == "categories") {
                $pl_css."elseif-1";
                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf_module_cat_name-" . $moduleKey . " {";
                $pl_css.=  generatePlModuleCSS($module->settings, "default", $module->style);
                $pl_css.=  "}";

                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf_module_cat_name-" . $moduleKey . ":hover{";
                $pl_css.=  generatePlModuleCSS($module->settings, "hover", $module->style);
                $pl_css.=  "}";
            } else {
                if ($module->key != "excerpt") {
                    $pl_css."else-1";
                    $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . "{";
                    $pl_css.=  generatePlModuleCSS($module->settings, "default", $module->style);
                    $pl_css.=  "}";

                    $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey .":hover{";
                    $pl_css.=  generatePlModuleCSS($module->settings, "hover", $module->style);
                    $pl_css.=  "}";
                }
            }

            if (($module->key == "button" && property_exists($module->settings,'link') && property_exists($module->settings->link,'visibility') && $module->settings->link->visibility != true) || ($module->key == "title" && property_exists($module->settings,'link') && property_exists($module->settings->link,'visibility') && $module->settings->link->visibility != true) || ($module->key == "excerpt")) {
                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . " {";
                $pl_css.=  generatePlModuleCSS($module->settings, "default", $module->style);
                $pl_css.=  "}";

                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . ":hover {";
                $pl_css.=  generatePlModuleCSS($module->settings, "hover", $module->style);
                $pl_css.=  "}";
            }
            if ($module->key == "customfield") {
                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . " .caf-builder-custom-filed-label{";
                $pl_css.=  generatePlLabelCSS("default", $module->style);
                $pl_css.=  "}";
                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . " .caf-builder-custom-filed-label:hover{";
                $pl_css.=  generatePlLabelCSS("hover", $module->style);
                $pl_css.=  "}";

                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey . " .caf-builder-custom-filed-value{";
                $pl_css.=  generatePlMetaCSS("default", $module->style);
                $pl_css.=  "}";
                $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . " .caf-module-" . $moduleKey ." .caf-builder-custom-filed-value:hover{";
                $pl_css.=  generatePlMetaCSS("hover", $module->style);
                $pl_css.=  "}";
            }
        }
        $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . "{";
        $pl_css.=  generatePlCSS($column->settings,'default', $column->style);
        $pl_css.=  "}";

        $pl_css.=  ".caf-row-" . $rowkey . " .caf-column-" . $columnKey . ":hover{";
        $pl_css.= generatePlCSS($column->settings,'hover', $column->style);
        $pl_css.=  "}";
    }
    $pl_css.=  ".caf-row-" . $rowkey . "{";
    $pl_css.=  generatePlCSS($row->settings,'default', $row->style);
    $pl_css.=  "}";

    $pl_css.=  ".caf-row-" . $rowkey . ":hover{";
    $pl_css.=  generatePlCSS($row->settings,'hover', $row->style);
    $pl_css.=  "}";
}

if ($extra_data && property_exists($extra_data,'custom_css')) {

    $pl_css.= "  ".$extra_data->custom_css;

}
wp_add_inline_style($handle, $pl_css);
if(count($options)> 0){
?>
<script>
let postLayoutData = <?php echo json_encode($options); ?>;

postLayoutData?.map((row, rowindex) => {

    if (
        !document.getElementById(row?.style?.default?.fontFamily) &&
        row?.style?.default?.fontFamily
    ) {
        const script = document.createElement("link");
        script.href =
            "https://fonts.googleapis.com/css?family=" +
            row?.style?.default?.fontFamily +
            ":regular&display=swap";
        script.async = true;
        script.id = row?.style?.default?.fontFamily;
        script.type = "text/css";
        script.rel = "stylesheet";
        document.body.appendChild(script);
    }
    if (
        !document.getElementById(row?.style?.hover?.fontFamily) &&
        row?.style?.hover?.fontFamily
    ) {
        const script = document.createElement("link");
        script.href =
            "https://fonts.googleapis.com/css?family=" +
            row?.style?.hover?.fontFamily +
            ":regular&display=swap";
        script.async = true;
        script.id = row?.style?.hover?.fontFamily;
        script.type = "text/css";
        script.rel = "stylesheet";
        document.body.appendChild(script);
    }
    row.data?.map((column, columnindex) => {
        {
            if (
                !document.getElementById(column?.style?.default?.fontFamily) &&
                column?.style?.default?.fontFamily
            ) {
                const script = document.createElement("link");
                script.href =
                    "https://fonts.googleapis.com/css?family=" +
                    column?.style?.default?.fontFamily +
                    ":regular&display=swap";
                script.async = true;
                script.id = column?.style?.default?.fontFamily;
                script.type = "text/css";
                script.rel = "stylesheet";
                document.body.appendChild(script);
            }
            if (
                !document.getElementById(column?.style?.hover?.fontFamily) &&
                column?.style?.hover?.fontFamily
            ) {
                const script = document.createElement("link");
                script.href =
                    "https://fonts.googleapis.com/css?family=" +
                    column?.style?.hover?.fontFamily +
                    ":regular&display=swap";
                script.async = true;
                script.id = column?.style?.hover?.fontFamily;
                script.type = "text/css";
                script.rel = "stylesheet";
                document.body.appendChild(script);
            }
            column.data?.map((module, moduleindex) => {
                /*start for custom field label and field value font Family links*/
                if (module?.key == 'customfield') {
                    if (
                        !document.getElementById(module?.style?.default?.label?.fontFamily) &&
                        module?.style?.default?.label?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.default?.label?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.default?.label?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }
                    if (
                        !document.getElementById(module?.style?.hover?.label?.fontFamily) &&
                        module?.style?.hover?.label?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.hover?.label?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.hover?.label?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }

                    if (
                        !document.getElementById(module?.style?.default?.meta?.fontFamily) &&
                        module?.style?.default?.meta?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.default?.meta?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.default?.meta?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }
                    if (
                        !document.getElementById(module?.style?.hover?.meta?.fontFamily) &&
                        module?.style?.hover?.meta?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.hover?.meta?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.hover?.meta?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }
                }

                /*end for custom field label and field value font Family links*/
                else {
                    if (
                        !document.getElementById(module?.style?.default?.fontFamily) &&
                        module?.style?.default?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.default?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.default?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }
                    if (
                        !document.getElementById(module?.style?.hover?.fontFamily) &&
                        module?.style?.hover?.fontFamily
                    ) {
                        const script = document.createElement("link");
                        script.href =
                            "https://fonts.googleapis.com/css?family=" +
                            module?.style?.hover?.fontFamily +
                            ":regular&display=swap";
                        script.async = true;
                        script.id = module?.style?.hover?.fontFamily;
                        script.type = "text/css";
                        script.rel = "stylesheet";
                        document.body.appendChild(script);
                    }
                }
            });
        }
    });

});
</script>
<?php
}