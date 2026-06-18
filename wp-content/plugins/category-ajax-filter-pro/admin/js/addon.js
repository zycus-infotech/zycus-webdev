jQuery(document).ready(function($){
    //console.log(tc_caf_ajax);
    $(".caf-addon-activate").click(function(e){
        e.preventDefault();
        $.ajax({
        url: tc_caf_ajax.ajax_url,
        type: "POST",
        dataType : "html",
        data: {action:"admin_verify_caf_builder_addon_license",nonce_ajax:tc_caf_ajax.nonce,ajax_call:"Yes"},
        success: function(result) {
           console.log(result);
           if(result=='Yes' || result=='refresh'){
            window.location.href = tc_caf_ajax.site_base_url + '/wp-admin/edit.php?post_type=caf_posts&page=caf_addons';
           }
           if(result=='No'){
            alert("Please Purchase Before");

           }
        }
        
        });
        
        
    })

})