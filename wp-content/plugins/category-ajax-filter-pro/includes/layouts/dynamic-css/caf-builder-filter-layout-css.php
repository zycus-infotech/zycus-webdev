<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$fl_css=".caf-test-sachin-filter{
    color:'blue';
}";

$filter_data = '';
$extra_data = '';
if (get_option($caf_filter_layout)) {
    $all_data = get_option($caf_filter_layout);
    $filter_data = $all_data['filter_layout'];
     $extra_data = $all_data['extra_data'];
}
wp_add_inline_style($handle,$fl_css);


if(count($filter_data)> 0){
?>
     <script>
                let filterData = <?php echo json_encode($filter_data); ?>;
                /*============================================== Start Font Family Linking =========================================================*/
                /* Start For Row */
                filterData?.map((row, rowindex) => {
                    {
                        if (
                            !document.getElementById(row?.style?.default.desktop?.fontFamily) &&
                            row?.style?.default.desktop?.fontFamily
                        ) {
                            const script = document.createElement("link");
                            script.href =
                                "https://fonts.googleapis.com/css?family=" +
                                row?.style?.default.desktop?.fontFamily +
                                ":regular&display=swap";
                            script.async = true;
                            script.id = row?.style?.default.desktop?.fontFamily;
                            script.type = "text/css";
                            script.rel = "stylesheet";
                            document.body.appendChild(script);
                        }
                        if (
                            !document.getElementById(row?.style?.default.mobile?.fontFamily) &&
                            row?.style?.default.mobile?.fontFamily
                        ) {
                            const script = document.createElement("link");
                            script.href =
                                "https://fonts.googleapis.com/css?family=" +
                                row?.style?.default.mobile?.fontFamily +
                                ":regular&display=swap";
                            script.async = true;
                            script.id = row?.style?.default.mobile?.fontFamily;
                            script.type = "text/css";
                            script.rel = "stylesheet";
                            document.body.appendChild(script);
                        }
                        if (
                            !document.getElementById(row?.style?.hover.desktop?.fontFamily) &&
                            row?.style?.hover.desktop?.fontFamily
                        ) {
                            const script = document.createElement("link");
                            script.href =
                                "https://fonts.googleapis.com/css?family=" +
                                row?.style?.hover.desktop?.fontFamily +
                                ":regular&display=swap";
                            script.async = true;
                            script.id = row?.style?.hover.desktop?.fontFamily;
                            script.type = "text/css";
                            script.rel = "stylesheet";
                            document.body.appendChild(script);
                        }
                        if (
                            !document.getElementById(row?.style?.hover.mobile?.fontFamily) &&
                            row?.style?.hover.mobile?.fontFamily
                        ) {
                            const script = document.createElement("link");
                            script.href =
                                "https://fonts.googleapis.com/css?family=" +
                                row?.style?.hover.mobile?.fontFamily +
                                ":regular&display=swap";
                            script.async = true;
                            script.id = row?.style?.hover.mobile?.fontFamily;
                            script.type = "text/css";
                            script.rel = "stylesheet";
                            document.body.appendChild(script);
                        }
                        /* Start For Column */
                        row.data?.map((column, columnindex) => {
                            {
                                if (
                                    !document.getElementById(column?.style?.default.desktop?.fontFamily) &&
                                    column?.style?.default.desktop?.fontFamily
                                ) {
                                    const script = document.createElement("link");
                                    script.href =
                                        "https://fonts.googleapis.com/css?family=" +
                                        column?.style?.default.desktop?.fontFamily +
                                        ":regular&display=swap";
                                    script.async = true;
                                    script.id = column?.style?.default.desktop?.fontFamily;
                                    script.type = "text/css";
                                    script.rel = "stylesheet";
                                    document.body.appendChild(script);
                                }
                                if (
                                    !document.getElementById(column?.style?.default.mobile?.fontFamily) &&
                                    column?.style?.default.mobile?.fontFamily
                                ) {
                                    const script = document.createElement("link");
                                    script.href =
                                        "https://fonts.googleapis.com/css?family=" +
                                        column?.style?.default.mobile?.fontFamily +
                                        ":regular&display=swap";
                                    script.async = true;
                                    script.id = column?.style?.default.mobile?.fontFamily;
                                    script.type = "text/css";
                                    script.rel = "stylesheet";
                                    document.body.appendChild(script);
                                }
                                if (
                                    !document.getElementById(column?.style?.hover.desktop?.fontFamily) &&
                                    column?.style?.hover.desktop?.fontFamily
                                ) {
                                    const script = document.createElement("link");
                                    script.href =
                                        "https://fonts.googleapis.com/css?family=" +
                                        column?.style?.hover.desktop?.fontFamily +
                                        ":regular&display=swap";
                                    script.async = true;
                                    script.id = column?.style?.hover.desktop?.fontFamily;
                                    script.type = "text/css";
                                    script.rel = "stylesheet";
                                    document.body.appendChild(script);
                                }
                                if (
                                    !document.getElementById(column?.style?.hover.mobile?.fontFamily) &&
                                    column?.style?.hover.mobile?.fontFamily
                                ) {
                                    const script = document.createElement("link");
                                    script.href =
                                        "https://fonts.googleapis.com/css?family=" +
                                        column?.style?.hover.mobile?.fontFamily +
                                        ":regular&display=swap";
                                    script.async = true;
                                    script.id = column?.style?.hover.mobile?.fontFamily;
                                    script.type = "text/css";
                                    script.rel = "stylesheet";
                                    document.body.appendChild(script);
                                }
                                /* Start For Module */

                                column.data?.map((module, moduleindex) => {
                                    if (
                                        !document.getElementById(module?.style?.default.desktop.container?.fontFamily) &&
                                        module?.style?.default.desktop.container?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.desktop.container?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.desktop.container?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.default.desktop.header?.fontFamily) &&
                                        module?.style?.default.desktop.header?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.desktop.header?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.desktop.header?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.default.desktop.meta?.fontFamily) &&
                                        module?.style?.default.desktop.meta?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.desktop.meta?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.desktop.meta?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.default.mobile.container?.fontFamily) &&
                                        module?.style?.default.mobile.container?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.mobile.container?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.mobile.container?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.default.mobile.header?.fontFamily) &&
                                        module?.style?.default.mobile.header?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.mobile.header?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.mobile.header?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.default.mobile.meta?.fontFamily) &&
                                        module?.style?.default.mobile.meta?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.default.mobile.meta?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.default.mobile.meta?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.desktop.container?.fontFamily) &&
                                        module?.style?.hover.desktop.container?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.desktop.container?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.desktop.container?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.desktop.header?.fontFamily) &&
                                        module?.style?.hover.desktop.header?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.desktop.header?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.desktop.header?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.desktop.meta?.fontFamily) &&
                                        module?.style?.hover.desktop.meta?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.desktop.meta?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.desktop.meta?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.mobile.container?.fontFamily) &&
                                        module?.style?.hover.mobile.container?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.mobile.container?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.mobile.container?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.mobile.header?.fontFamily) &&
                                        module?.style?.hover.mobile.header?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.mobile.header?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.mobile.header?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                    if (
                                        !document.getElementById(module?.style?.hover.mobile.meta?.fontFamily) &&
                                        module?.style?.hover.mobile.meta?.fontFamily
                                    ) {
                                        const script = document.createElement("link");
                                        script.href =
                                            "https://fonts.googleapis.com/css?family=" +
                                            module?.style?.hover.mobile.meta?.fontFamily +
                                            ":regular&display=swap";
                                        script.async = true;
                                        script.id = module?.style?.hover.mobile.meta?.fontFamily;
                                        script.type = "text/css";
                                        script.rel = "stylesheet";
                                        document.body.appendChild(script);
                                    }
                                });
                            }
                        });
                    }
                });
                /*============================================== End Font Family Linking =========================================================*/
            </script>

<?php
}

