$("#registration").on("submit", function (event) {
  const name = $("#name").val().trim();
  const email = $("#email").val().trim();
  const password = $("#password").val();
  const confirmPassword = $("#confirm_password").val();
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

  if (!password) {
    event.preventDefault();
    $("#error").text("Please enter a password.");
    $("#password").trigger("focus");
    return;
  }

  if (password !== confirmPassword) {
    event.preventDefault();
    $("#error").text("Passwords do not match.");
    $("#confirm_password").trigger("focus");
    return;
  }
});