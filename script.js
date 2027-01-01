$("#registration").on("submit", function (event) {
  const name = $("#name").val().trim();
  const email = $("#email").val().trim();
  const phone = $("#phone").val().trim();
  const course = $("#course").val();
  const semester = $("#semester").val();
  $("#error").text("");

  if (!name) {
    event.preventDefault();
    $("#error").text("Please enter your full name.");
    $("#name").trigger("focus");
    return;
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!email || !emailRegex.test(email)) {
    event.preventDefault();
    $("#error").text("Please enter a valid email address.");
    $("#email").trigger("focus");
    return;
  }

  const phoneRegex = /^[0-9]{10}$/;
  if (!phone || !phoneRegex.test(phone)) {
    event.preventDefault();
    $("#error").text("Please enter a valid 10-digit phone number.");
    $("#phone").trigger("focus");
    return;
  }

  if (!course) {
    event.preventDefault();
    $("#error").text("Please select a course.");
    $("#course").trigger("focus");
    return;
  }

  if (!semester || !["3", "5", "7"].includes(semester)) {
    event.preventDefault();
    $("#error").text("Please select a valid semester.");
    $("#semester").trigger("focus");
    return;
  }
});