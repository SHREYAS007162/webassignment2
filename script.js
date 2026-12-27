$("#registration").on("submit", function (event) {
  const name = $("#name").val().trim();
  $("#error").text("");

  if (!name) {
    event.preventDefault();
    $("#error").text("Please enter your full name.");
    $("#name").trigger("focus");
  }
});