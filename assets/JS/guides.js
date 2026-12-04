document.getElementById("guideSearchForm").onsubmit = function (event) {
  event.preventDefault();
  var place = document.getElementById("guidePlace").value;
  var cards = document.getElementsByClassName("guide-card");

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

function guideTotal() {
  var guideSelect = document.getElementById("bookingGuidePlace");
  var total = document.getElementById("guideTotal");
  if (guideSelect.value && total) {
    total.innerHTML = money(guideSelect.value);
  }
}

function loadGuides() {
  fetch("backend/user/services.php?category=guide")
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (!data.success) {
        return;
      }

      var grid = document.querySelector(".guide-card").parentElement;
      var select = document.getElementById("bookingGuidePlace");
      grid.innerHTML = "";
      select.innerHTML = "";

      data.services.forEach(function (item) {
        grid.innerHTML += '<article class="card guide-card" data-place="' + item.place + '"><img src="' + item.image + '" alt="' + item.place + '"><h3>' + item.title + '</h3><p>' + item.description + '</p><p class="price">' + money(item.price) + '</p></article>';
        select.innerHTML += '<option value="' + item.price + '">' + item.title + ' - ' + money(item.price) + '</option>';
      });

      guideTotal();
    });
}

loadGuides();
document.getElementById("bookingGuidePlace").onchange = guideTotal;

document.getElementById("guideBookingForm").onsubmit = function (event) {
  event.preventDefault();

  var guideSelect = document.getElementById("bookingGuidePlace");
  var price = guideSelect.value;
  var formData = new FormData();
  formData.append("service_type", "guide");
  formData.append("customer_name", document.getElementById("guideCustomer").value);
  formData.append("phone", document.getElementById("guidePhone").value);
  formData.append("email", document.getElementById("guideEmail").value);
  formData.append("address", document.getElementById("guideAddress").value);
  formData.append("item_name", guideSelect.options[guideSelect.selectedIndex].text);
  formData.append("travel_date", document.getElementById("guideDate").value);
  formData.append("quantity", 1);
  formData.append("unit_price", price);
  formData.append("total_price", price);

  fetch("backend/user/booking.php", { method: "POST", body: formData })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("guideBookingMessage").innerHTML = '<p class="' + (data.success ? "message" : "error") + '">' + data.message + "</p>";
      if (data.success) {
        document.getElementById("guideBookingForm").reset();
        guideTotal();
      }
    })
    .catch(function () {
      document.getElementById("guideBookingMessage").innerHTML = '<p class="error">Backend connection failed.</p>';
    });
};
