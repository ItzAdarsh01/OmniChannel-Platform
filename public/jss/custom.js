function showTab(tabId, button) {
  // Hide all tab content
  const allTabs = document.querySelectorAll('.tab-content');
  allTabs.forEach(tab => {
    tab.classList.remove('active');
  });

  // Remove active class from all buttons
  const allButtons = document.querySelectorAll('.tab-button');
  allButtons.forEach(btn => {
    btn.classList.remove('active');
  });

  // Show the clicked tab content
  const activeTab = document.getElementById(tabId);
  activeTab.classList.add('active');

  // Add active class to the clicked button
  button.classList.add('active');
}

    // Initialize mCustomScrollbar for vertical scrolling
    // $(document).ready(function(){
    //   $(".scroll-container").mCustomScrollbar({
    //     axis: "y",                // Only allow vertical scrolling (scrollY)
    //     theme: "minimal",         // Apply minimal theme
    //     scrollInertia: 300,       // Smooth scrolling inertia
    //     autoHideScrollbar: true,  // Auto-hide scrollbar when not in use
    //     scrollButtons: { enable: true }, // Enable scroll buttons (up/down)
    //     mouseWheel: { preventDefault: true }, // Prevent default mouse wheel behavior
    //   });
    // });
