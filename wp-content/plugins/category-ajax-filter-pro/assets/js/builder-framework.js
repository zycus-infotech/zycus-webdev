//
console.log("builder script working!");
jQuery(function ($) {
    /* Function to toggle the filter module while click on header label 
       Function is responsible only for filter layout made with builder.
    */
    $(".caf-module-filter.toggled .label-header").click(function () {
        var div = $(this);
        if ($(this).closest(".caf-module-filter").hasClass('toggle_closed')) {
            $(div).find('i').addClass('fa-chevron-up').removeClass('fa-chevron-down');
            $(this).closest(".caf-module-filter").find('ul').slideToggle(function () {
                $(div).closest(".caf-module-filter").removeClass('toggle_closed');

            });


        }
        else {
            $(div).find('i').addClass('fa-chevron-down').removeClass('fa-chevron-up');
            $(this).closest(".caf-module-filter").find('ul').slideToggle(function () {
                $(div).closest(".caf-module-filter").addClass('toggle_closed');

            });

        }

    });


    $(".caf_module_dropdown_filter .selection-list-default").click(function(){
        console.log("test");
        if($(this).find('i').hasClass('fa-chevron-down')) {
        $(this).find('i').addClass('fa-chevron-up').removeClass('fa-chevron-down');
        }
        else {
            $(this).find('i').addClass('fa-chevron-down').removeClass('fa-chevron-up');
        }
        $(this).closest(".caf_module_dropdown_filter").find('ul.selection-list').slideToggle();
    })
    var termsObj = {};

    $(".caf-filter-main-container li label input[type='checkbox'].caf-taxo-input").change(function () {
        var term_key = $(this).closest("li").attr("data-term-key");
        var tax_key = $(this).closest("li").attr("data-tax-key");
        var module_index = $(this).closest("li").attr("data-module-index");
    
        // Store data in the object
        if (!termsObj[tax_key]) {
            termsObj[tax_key] = [];
        }
    
        // Create an object to store both term_key and module_index
        var termData = {
            term_key: term_key,
            module_index: module_index
        };
    
        // Check if the term_key with the same module_index exists
        var exists = termsObj[tax_key].some(function(item) {
            return item.term_key === term_key && item.module_index === module_index;
        });
    
        // If the checkbox is checked
        if ($(this).is(":checked")) {
            // If multi-selection is enabled
            if ($(this).closest(".caf-module-filter").hasClass('multi-selection')) {
                if (!exists) {
                    // In multi-selection mode, add new terms without removing existing ones
                    termsObj[tax_key].push(termData);
                }
            } else {
                // In single-selection mode, uncheck other checkboxes in the same group
                // Find and uncheck all other checkboxes within the same taxonomy group
                $(this).closest(".caf-filter-main-container").find("li label input[type='checkbox']").not(this).prop("checked", false);
    
                // Remove all other terms from the same taxonomy group in the object
                termsObj[tax_key] = [termData]; // Only keep the current selection
            }
        } else {
            // If the checkbox is unchecked, remove the term
            termsObj[tax_key] = termsObj[tax_key].filter(function(item) {
                return !(item.term_key === term_key && item.module_index === module_index);
            });
        }
    
        console.log(termsObj); // Output the updated termsObj
    });
    

    

    

})