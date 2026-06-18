<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
<?php 
	astra_content_after();
		
	astra_footer_before();
		
	astra_footer();
		
	astra_footer_after(); 
?>
	</div><!-- #page -->
<?php 
	astra_body_bottom();    
    wp_footer(); 
?>

<script id=myScript>
function loadSVGasXML()
{
    var SVGFile="/wp-content/uploads/2023/04/wheel.svg"
    var loadXML = new XMLHttpRequest;
    function handler(){
        if(loadXML.readyState == 4 &&loadXML.status == 200){
               svgDiv.innerHTML=loadXML.responseText
        }
    }
    if (loadXML != null){
        loadXML.open("GET", SVGFile, true);
        loadXML.onreadystatechange = handler;
        loadXML.send();
    }
}
</script>
<script>
document.addEventListener("onload",init(),false)
function init()
{
    loadSVGasXML()
}
</script>
<script>
jQuery(document).ready(function(){
//     jQuery('#reviews').html(jQuery('#reviews_items .fusion-builder-row').html());
	jQuery(".uael-content").append(jQuery(".uael-modal-close").clone());
});
</script>
<script>
    j = jQuery.noConflict();
    j(document).ready(function() {

        j(".fdval input").keypress(function(e) {

            if (e.which == 32) {
                return true;
            } else if (e.which > 31 && (e.which < 65 || e.which > 90) && (e.which < 97 || e.which >
                    122) || e.which == 13) {
                return false;
            }
            if (j(this).val().length > 300) {
                return false;
            }
        });


        j(".message textarea").change(function(e) {
            j(this).parent().closest("div").find('.messageErr').remove();

            if (j(this).val().length > 200) {
                j(this).parent().closest("div").append(
                    '<div style="color:red" class="messageErr" >Please enter within 200 letters</div>'
                );
                j(this).val("");
            }
            // var pattern = /^[a-z\d\-_.,\s]+j/i;
            if (
                j(this).val().includes("http") ||
                j(this).val().includes("www") ||
                j(this).val().includes(".com") ||
                j(this).val().includes(".in")
                // !pattern.test(j(this).val())
            ) {
                j(this).parent().closest("div").append(
                    '<div style="color:red" class="messageErr" >Please enter only alpha numeric letters.</div>'
                );
                j(this).val("");
            }
        });

        j(".message textarea").keypress(function(e) {
            j(this).parent().closest("div").find('.messageErr').remove();

            if (j(this).val().length > 199) {
                j(this).parent().closest("div").append(
                    '<div style="color:red" class="messageErr" >Please enter within 200 letters</div>'
                );
                j(this).val("");
            }

        });
      

	j('.rebMapData').on('click',function(){
		var map_id = j(this).attr('id');
		j('.rebMapData').removeClass('rebActive_layer_tab');
		j('.rebMapDataText').removeClass('rebActiveDatatext');
		j(this).addClass('rebActive_layer_tab');
		j('.rebMapDataText').css('display','none');
		j('.' + map_id).fadeIn();
	});
	    
 });
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const toggles = [
    { button: "m-user", content: "mcon-user" },
    { button: "m-lang", content: "mcon-lang" },
    { button: "m-search", content: "mcon-search" },
  ];

  toggles.forEach(({ button, content }) => {
    const buttonEl = document.getElementById(button);
    const contentEl = document.getElementById(content);

    buttonEl.addEventListener("click", () => {
      // Hide all other content divs
      toggles.forEach(({ content: otherContent }) => {
        if (content !== otherContent) {
          document.getElementById(otherContent).classList.add("hidden-m");
        }
      });

      // Toggle visibility of the clicked content div
      contentEl.classList.toggle("hidden-m");
    });
  });
});

// Header search
// Get the elements
// Get the elements
const hSearch = document.getElementById('h-search');
const mobileHSearch = document.getElementById('mobile-h-search'); // New element for mobile
const hSearcContainer = document.getElementById('h-searc-container');

// Define a buffer zone height (in pixels)
const bufferZone = 200;

// Track dropdown visibility state
let isDropdownOpen = false;

// Helper function to detect mobile
function isMobile() {
    return window.innerWidth <= 768; // Adjust breakpoint as needed
}

// Function to show the dropdown
function showContainer() {
    isDropdownOpen = true;
    hSearcContainer.style.display = 'block';
}

// Function to hide the dropdown
function hideContainer() {
    isDropdownOpen = false;
    setTimeout(() => {
        if (!isDropdownOpen) {
            hSearcContainer.style.display = 'none';
        }
    }, 200); // Add a slight delay for smooth interaction
}

// Function to toggle the dropdown for mobile
function toggleContainer() {
    isDropdownOpen = !isDropdownOpen;
    hSearcContainer.style.display = isDropdownOpen ? 'block' : 'none';
}

// Add dynamic event listeners based on device type
function initializeEvents() {
    if (isMobile()) {
        // Remove desktop hover events
        hSearch.removeEventListener('mouseenter', showContainer);
        hSearch.removeEventListener('mouseleave', hideContainer);
        hSearcContainer.removeEventListener('mouseenter', showContainer);
        hSearcContainer.removeEventListener('mouseleave', hideContainer);

        // Add mobile click event for new ID
        mobileHSearch.addEventListener('click', toggleContainer);

        // Close dropdown on outside click
        document.addEventListener('click', (event) => {
            if (!mobileHSearch.contains(event.target) && !hSearcContainer.contains(event.target)) {
                isDropdownOpen = false;
                hSearcContainer.style.display = 'none';
            }
        });
    } else {
        // Remove mobile click events
        mobileHSearch.removeEventListener('click', toggleContainer);

        // Add desktop hover events
        hSearch.addEventListener('mouseenter', showContainer);
        hSearch.addEventListener('mouseleave', (event) => {
            const rect = hSearch.getBoundingClientRect();
            if (
                event.clientY > rect.bottom &&
                event.clientY < rect.bottom + bufferZone // Check if mouse is in the buffer zone
            ) {
                return; // Do nothing if mouse is in the buffer zone
            }
            hideContainer();
        });

        hSearcContainer.addEventListener('mouseenter', showContainer);
        hSearcContainer.addEventListener('mouseleave', hideContainer);
    }
}

// Initialize events on page load
initializeEvents();

// Reinitialize events on window resize to handle screen changes
window.addEventListener('resize', initializeEvents);

</script>
<script>
/*  const khfilterM = document.getElementById('khfilter-m');
  const mkhfilterCon = document.getElementById('mkhfilter-con');
  const closeFm = document.getElementById('closefm');

  // Open filter container
  khfilterM.addEventListener('click', () => {
    mkhfilterCon.classList.add('active');
    createOverlay();
  });

  // Close filter container and remove overlay
  closeFm.addEventListener('click', () => {
    mkhfilterCon.classList.remove('active');
    removeOverlay();
  });

  // Function to create and display the overlay
  function createOverlay() {
    const overlay = document.createElement('div');
    overlay.className = 'overlay-div';
    overlay.id = 'dynamic-overlay';
    document.body.appendChild(overlay);

    // Close filter container on overlay click
    overlay.addEventListener('click', () => {
      mkhfilterCon.classList.remove('active');
      removeOverlay();
    });
  }

  // Function to remove the overlay
  function removeOverlay() {
    const overlay = document.getElementById('dynamic-overlay');
    if (overlay) {
      overlay.remove();
    }
  }*/
</script>

 
<script>
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('fullaccess') && urlParams.get('fullaccess') === 'yes') {
        document.body.classList.add('fullaccess-enabled'); // Add class to body
    }
});

</script>




	</body>
</html>
