/*=========================================================================================
    File Name: Form-Repeater.js
    Description: form repeater page specific js
    ----------------------------------------------------------------------------------------
    Item Name: Frest HTML Admin Template
    Version: 1.0
    Author: PIXINVENT
    Author URL: http://www.themeforest.net/user/pixinvent
==========================================================================================*/

// $(document).ready(function () {
//   // form repeater jquery
//   $('.file-repeater, .contact-repeater, .repeater-default').repeater({
//     show: function () {
//       $(this).slideDown();
//     },
//     hide: function (deleteElement) {
//       if (confirm('Are you sure you want to delete this element?')) {
//         $(this).slideUp(deleteElement);
//       }
//     }
//   });

// });


$(document).ready(function () {
  var maxFiles = 5; // Maximum number of files allowed

  // Initialize the repeater
  $('.file-repeater').repeater({
    show: function () {
      // Get the current number of file input fields
      var fileInputs = $('.file-repeater').find('input[type="file"]');
      

      // Check if the total file inputs are equal to or exceed the limit
      if (fileInputs.length > maxFiles) {
        alert('You can only upload a maximum of ' + maxFiles + ' files.');
        return; // Prevent adding more fields
      }

      // Add the input field if under the limit
      $(this).slideDown();
    },
    hide: function (deleteElement) {
      if (confirm('Are you sure you want to delete this file?')) {
        // Slide up the field and execute the callback
        $(this).slideUp(deleteElement);

        // After deleting, re-enable "Add" button if it was previously disabled
        setTimeout(function () {
          var fileInputs = $('.file-repeater').find('input[type="file"]');
          if (fileInputs.length < maxFiles) {
            // Re-enable Add button (if it exists or is controlled manually)
            $('.add-btn').prop('disabled', false);
          }
        }, 400); // Wait until the element is completely removed
      }
    }
  });

  // Optionally handle file selection (no restrictions here)
  $('form').on('change', 'input[type="file"]', function () {
    // Do nothing when file inputs are selected
  });
});

