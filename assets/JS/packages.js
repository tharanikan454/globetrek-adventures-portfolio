document.getElementById("packageSearchForm").onsubmit = function (event) {
  event.preventDefault();
  var place = document.getElementById("packagePlace").value;
  var cards = document.getElementsByClassName("package-card");

  for (var i = 0; i < cards.length; i++) {
    if (place === "all" || cards[i].getAttribute("data-place") === place) {
      cards[i].style.display = "block";
    } else {
      cards[i].style.display = "none";
    }
  }
};

function money(value) {
  return "Rs. " + Number(value).toLocaleString();
}

function loadPackages() {
  fetch("backend/user/services.php?category=package")
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (!data.success) {
        return;
      }

      var grid = document.querySelector(".package-card").parentElement;
      var select = document.getElementById("bookingPackage");
      grid.innerHTML = "";
      select.innerHTML = "";

      data.services.forEach(function (item) {
        grid.innerHTML += '<article class="card package-card" data-place="' + item.place + '"><img src="' + item.image + '" alt="' + item.place + '"><h3>' + item.title + '</h3><p>' + item.description + '</p><p class="price">' + money(item.price) + '</p></article>';
        select.innerHTML += '<option value="' + item.price + '">' + item.title + ' - ' + money(item.price) + '</option>';
      });

      packageTotal();
    });
}

function packageTotal() {
  var price = document.getElementById("bookingPackage").value;
  var count = document.getElementById("travelers").value;
  document.getElementById("packageTotal").innerHTML = "Rs. " + (price * count);
}

document.getElementById("bookingPackage").onchange = packageTotal;
document.getElementById("travelers").oninput = packageTotal;
loadPackages();

document.getElementById("bookingForm").onsubmit = function (event) {
  event.preventDefault();

  var packageSelect = document.getElementById("bookingPackage");
  var travelers = document.getElementById("travelers").value;
  var price = packageSelect.value;
  var formData = new FormData();
  formData.append("service_type", "package");
  formData.append("customer_name", document.getElementById("customerName").value);
  formData.append("phone", document.getElementById("packagePhone").value);
  formData.append("email", document.getElementById("packageEmail").value);
  formData.append("address", document.getElementById("packageAddress").value);
  formData.append("travel_date", document.getElementById("packageDate").value);
  formData.append("item_name", packageSelect.options[packageSelect.selectedIndex].text);
  formData.append("quantity", travelers);
  formData.append("unit_price", price);
  formData.append("total_price", price * travelers);

  fetch("backend/user/booking.php", { method: "POST", body: formData })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("packageMessage").innerHTML = '<p class="' + (data.success ? "message" : "error") + '">' + data.message + "</p>";
      if (data.success) {
        document.getElementById("bookingForm").reset();
        packageTotal();
      }
    })
    .catch(function () {
      document.getElementById("packageMessage").innerHTML = '<p class="error">Backend connection failed.</p>';
    });
};
