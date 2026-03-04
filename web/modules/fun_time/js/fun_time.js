(function ($, Drupal) {
  Drupal.behaviors.funTimeColorChange = {
    attach: function (context, settings) {
      var $h1 = $('h1', context);
      if ($h1.length) {
        setInterval(function () {
          var colors = ['red', 'blue', 'green', 'purple', 'orange'];
          var randomColor = colors[Math.floor(Math.random() * colors.length)];
          $h1.css('color', randomColor);
        }, 1000);
      }
    }
  };
})(jQuery, Drupal);