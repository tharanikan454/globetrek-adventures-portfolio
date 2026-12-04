document.getElementById("contactForm").onsubmit = function (event) {
  event.preventDefault();

  var formData = new FormData();
  formData.append("name", document.getElementById("name").value);
  formData.append("email", document.getElementById("email").value);
  formData.append("message", document.getElementById("message").value);

  fetch("backend/user/query.php", { method: "POST", body: formData })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("contactMessage").innerHTML = '<p class="' + (data.success ? "message" : "error") + '">' + data.message + "</p>";
      if (data.success) {
        document.getElementById("contactForm").reset();
      }
    })
    .catch(function () {
      document.getElementById("contactMessage").innerHTML = '<p class="error">Backend connection failed.</p>';
    });
};
