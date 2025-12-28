<?php
require_once __DIR__ . '/includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reservation Enquiry</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="assets/css/style.css?v=2.0">
</head>

<body>


<div class="container">
<form id="enquiryForm">

  <div class="row g-4">

    <!-- BOOKING DETAIL -->
    <div class="col-md-6">
      <div class="booking-card">
        <h5>Booking Detail</h5>

        <!-- CHECKIN / CHECKOUT -->
        <div class="date-row mb-3">
          <input type="date" name="checkin" class="form-control" required>
          <input type="date" name="checkout" class="form-control" required>
        </div>

        <!-- HOTEL / ROOM -->
        <div class="hotel-rooms mb-3">
          <select name="hotel_id" id="hotel" class="form-control" required>
            <option value="">Select Hotel</option>
            <?php
            $hotels = $conn->query("SELECT * FROM hotels");
            while ($h = $hotels->fetch_assoc()) {
              echo "<option value='{$h['id']}'>{$h['hotel_name']}</option>";
            }
            ?>
          </select>

          <select name="room_id" id="room" class="form-control" required>
            <option value="">Select Room</option>
          </select>
        </div>

        <!-- ROOMS / ADULTS / CHILDREN -->
        <div class="row">
          <div class="col">
            <input type="number" name="rooms" class="form-control" placeholder="Rooms" required>
          </div>
          <div class="col">
            <input type="number" name="adults" class="form-control" placeholder="Adults" required>
          </div>
          <div class="col">
            <input type="number" name="children" class="form-control" placeholder="Children">
          </div>
        </div>

        <textarea name="message" class="form-control mt-3" placeholder="Message"></textarea>
      </div>
    </div>

    <!-- PERSONAL DETAIL -->
    <div class="col-md-6">
      <div class="booking-card">
        <h5>Personal Detail</h5>

        <div class="personal-detail-part-one mb-3">
          <input name="full_name" class="form-control" placeholder="Full Name" required>
          <input name="phone" class="form-control" placeholder="Phone No" required>
        </div>

        <input name="email" class="form-control mb-3" placeholder="Email" required>
        <textarea name="address" class="form-control mb-3" placeholder="Address"></textarea>

        <button type="submit" class="btn btn-gold w-100">Send Enquiry</button>
      </div>
    </div>

  </div>
</form>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- AJAX -->
<script>
$("#hotel").change(function () {
  let hotelId = $(this).val();
  if (hotelId !== "") {
    $.get("get-rooms.php", { hotel_id: hotelId }, function (data) {
      $("#room").html(data);
    });
  } else {
    $("#room").html("<option value=''>Select Room</option>");
  }
});

$("#enquiryForm").submit(function(e){
  e.preventDefault();

  $.ajax({
    url: "submit-booking.php",
    type: "POST",
    data: $(this).serialize(),
    success: function(res){
      if(res === "success"){
        Swal.fire("Success","Enquiry saved successfully","success");
        $("#enquiryForm")[0].reset();
      } else {
        Swal.fire("Error","Something went wrong","error");
      }
    }
  });
});
</script>

</body>
</html>
