document.getElementById("resortSearchForm").onsubmit = function (event) {
  event.preventDefault();
  var place = document.getElementById("resortPlace").value;
  var cards = document.getElementsByClassName("resort-card");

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

function loadResorts() {
  fetch("backend/user/services.php?category=hotel")
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (!data.success) {
        return;
      }

      var grid = document.querySelector(".resort-card").parentElement;
      var select = document.getElementById("resortPrice");
      grid.innerHTML = "";
      select.innerHTML = "";

      data.services.forEach(function (item) {
        grid.innerHTML += '<article class="card resort-card" data-place="' + item.place + '"><img src="' + item.image + '" alt="' + item.place + '"><h3>' + item.title + '</h3><p>' + item.description + '</p><p class="price">' + money(item.price) + ' per night</p></article>';
        select.innerHTML += '<option value="' + item.price + '">' + item.title + ' - ' + money(item.price) + '</option>';
      });

      resortTotal();
    });
}

function resortTotal() {
  var price = document.getElementById("resortPrice").value;
  var nights = document.getElementById("nights").value;
  document.getElementById("resortTotal").innerHTML = "Rs. " + (price * nights);
}

document.getElementById("resortPrice").onchange = resortTotal;
document.getElementById("nights").oninput = resortTotal;
loadResorts();

document.getElementById("resortBookingForm").onsubmit = function (event) {
  event.preventDefault();

  var resortSelect = document.getElementById("resortPrice");
  var nights = document.getElementById("nights").value;
  var price = resortSelect.value;
  var formData = new FormData();
  formData.append("service_type", "hotel");
  formData.append("customer_name", document.getElementById("resortCustomer").value);
  formData.append("phone", document.getElementById("resortPhone").value);
  formData.append("email", document.getElementById("resortEmail").value);
  formData.append("address", document.getElementById("resortAddress").value);
  formData.append("travel_date", document.getElementById("checkInDate").value);
  formData.append("item_name", resortSelect.options[resortSelect.selectedIndex].text);
  formData.append("quantity", nights);
  formData.append("unit_price", price);
  formData.append("total_price", price * nights);

  fetch("backend/user/booking.php", { method: "POST", body: formData })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("resortMessage").innerHTML = '<p class="' + (data.success ? "message" : "error") + '">' + data.message + "</p>";
      if (data.success) {
        document.getElementById("resortBookingForm").reset();
        resortTotal();
      }
    })
    .catch(function () {
      document.getElementById("resortMessage").innerHTML = '<p class="error">Backend connection failed.</p>';
    });
};
