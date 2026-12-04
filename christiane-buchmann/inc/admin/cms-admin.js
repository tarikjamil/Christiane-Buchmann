(function ($) {
  function openMedia(targetId) {
    var frame = wp.media({
      title: "Choose image",
      button: { text: "Use this image" },
      multiple: false,
    });

    frame.on("select", function () {
      var attachment = frame.state().get("selection").first().toJSON();
      var url = attachment.url || "";
      var input = document.getElementById(targetId);
      if (input) {
        input.value = url;
      }
    });

    frame.open();
  }

  $(document).on("click", ".cb-cms-media", function (e) {
    e.preventDefault();
    var target = $(this).data("target");
    if (target) {
      openMedia(target);
    }
  });
})(jQuery);
