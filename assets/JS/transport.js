document.getElementById("transportSearchForm").onsubmit = function (event) {
  event.preventDefault();
  var place = document.getElementById("transportPlace").value;
  var cards = document.getElementsByClassName("transport-card");

  for (var i = 0; i < cards.length; i++) {
    if (place === "all" || cards[i].getAttribute("data-place") === place) {
      cards[i].style.display = "block";
    } else {
      cards[i].style.display = "none";
    }
  }

  document.getElementById("transportMessage").innerHTML = '<p class="message">Transport available.</p>';
};

function money(value) {
  return "Rs. " + Number(value).toLocaleString();
}

function loadTransport() {
  fetch("backend/user/services.php?category=transport")
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (!data.success) {
        return;
      }

      var grid = document.querySelector(".transport-card").parentElement;
      var select = document.getElementById("bookingTransportPlace");
      grid.innerHTML = "";
      select.innerHTML = "";

      data.services.forEach(function (item) {
        grid.innerHTML += '<article class="card transport-card" data-place="' + item.place + '" data-price="' + item.price + '"><img src="' + item.image + '" alt="' + item.place + '"><h3>' + item.title + '</h3><p>' + item.description + '</p><p class="price">' + money(item.price) + ' per day</p></article>';
        select.innerHTML += '<option value="' + item.price + '">' + item.title + ' - ' + money(item.price) + '</option>';
      });

      transportTotal();
    });
}

function transportTotal() {
  var price = document.getElementById("bookingTransportPlace").value;
  var days = document.getElementById("transportDays").value;
  document.getElementById("transportBookingTotal").innerHTML = "Rs. " + (price * days);
}

document.getElementById("bookingTransportPlace").onchange = transportTotal;
document.getElementById("transportDays").oninput = transportTotal;
loadTransport();

document.getElementById("transportBookingForm").onsubmit = function (event) {
  event.preventDefault();

  var transportSelect = document.getElementById("bookingTransportPlace");
  var days = document.getElementById("transportDays").value;
  var price = transportSelect.value;
  var formData = new FormData();
  formData.append("service_type", "transport");
  formData.append("customer_name", document.getElementById("transportCustomer").value);
  formData.append("phone", document.getElementById("transportPhone").value);
  formData.append("email", document.getElementById("transportEmail").value);
  formData.append("address", document.getElementById("transportAddress").value);
  formData.append("item_name", transportSelect.options[transportSelect.selectedIndex].text);
  formData.append("quantity", days);
  formData.append("unit_price", price);
  formData.append("total_price", price * days);

  fetch("backend/user/booking.php", { method: "POST", body: formData })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      document.getElementById("transportBookingMessage").innerHTML = '<p class="' + (data.success ? "message" : "error") + '">' + data.message + "</p>";
      if (data.success) {
        document.getElementById("transportBookingForm").reset();
        transportTotal();
      }
    })
    .catch(function () {
      document.getElementById("transportBookingMessage").innerHTML = '<p class="error">Backend connection failed.</p>';
    });
};
