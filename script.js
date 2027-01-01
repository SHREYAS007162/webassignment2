$("#registration").on("submit", function (event) {
  const name = $("#name").val().trim();
  const email = $("#email").val().trim();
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
});