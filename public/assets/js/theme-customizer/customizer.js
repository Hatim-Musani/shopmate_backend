(function ($) {
  // SETTING-SIDEBAR-TOGGLE
  $(document).ready(function () {
    const pageSidebar = document.querySelector(".page-sidebar");
    pageSidebar.classList.add("iconcolor-sidebar");
    pageSidebar.setAttribute("data-sidebar-layout", "iconcolor-sidebar");

    // Media query for screens below 1200px
    const mediaQuery = window.matchMedia("(max-width: 1200px)");

    // Function to handle the media query change
    function handleMediaQueryChange(event) {
      if (event.matches) {
        // Apply compact mode when the screen width is below 1200px
        $(".page-wrapper").addClass("compact-wrapper");
        $(".page-wrapper").removeClass("horizontal-sidebar");
      }
    }

    // Add a listener to the media query
    mediaQuery.addListener(handleMediaQueryChange);

    // Initial check of the media query when the page loads
    handleMediaQueryChange(mediaQuery);
  });
})(jQuery);