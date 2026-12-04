function showMessage(id, text, ok) {
  document.getElementById(id).innerHTML = '<p class="' + (ok ? "message" : "error") + '">' + text + "</p>";
}

function clearLoginFields() {
  document.getElementById("loginForm").reset();
  document.getElementById("registerForm").reset();
  document.getElementById("username").value = "";
  document.getElementById("password").value = "";
  document.getElementById("loginMessage").innerHTML = "";
  document.getElementById("registerMessage").innerHTML = "";
}

window.onload = function () {
  clearLoginFields();
  setTimeout(clearLoginFields, 300);
};

document.getElementById("loginForm").onsubmit = function (event) {
  event.preventDefault();

  var formData = new FormData();
  formData.append("username", document.getElementById("username").value);
  formData.append("password", document.getElementById("password").value);

  fetch("backend/auth/login.php", {
    method: "POST",
    body: formData
  })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      showMessage("loginMessage", data.message, data.success);
      if (data.success) {
        window.location.href = data.redirect;
      }
    })
    .catch(function () {
      showMessage("loginMessage", "Backend connection failed.", false);
    });
};

document.getElementById("registerForm").onsubmit = function (event) {
  event.preventDefault();

  if (document.getElementById("registerPassword").value === document.getElementById("confirmPassword").value) {
    var formData = new FormData();
    formData.append("full_name", document.getElementById("fullName").value);
    formData.append("email", document.getElementById("registerEmail").value);
    formData.append("phone", document.getElementById("registerPhone").value);
    formData.append("password", document.getElementById("registerPassword").value);
    formData.append("confirm_password", document.getElementById("confirmPassword").value);

    fetch("backend/auth/register.php", {
      method: "POST",
      body: formData
    })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        showMessage("registerMessage", data.message, data.success);
        if (data.success) {
          document.getElementById("registerForm").reset();
        }
      })
      .catch(function () {
        showMessage("registerMessage", "Backend connection failed.", false);
      });
  } else {
    showMessage("registerMessage", "Passwords do not match.", false);
  }
};
