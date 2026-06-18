<?php include('config.php'); ?>
<?php include('sidebar.php'); ?>
<?php
if (isset($_POST['btnadd'])) {
  $name = mysqli_real_escape_string($link, $_POST["name"]);
  $email = mysqli_real_escape_string($link, $_POST["email"]);
  $contact = mysqli_real_escape_string($link, $_POST["contact"]);
  $message = mysqli_real_escape_string($link, $_POST["message"]);


  $insert_query = "INSERT INTO feedback (name,email,contact,message) VALUES ('$name','$email','$contact','$message')";

  if (mysqli_query($link, $insert_query)) {
    echo "<script>alert('Feedback Submitted Successfully');</script>";
  } else {
    echo "<script>alert('Error in submitting feedback');</script>";
  }

  mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Add Feedback</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #feecde;
    }

    .card {
      margin-top: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .card-header {
      background-color: #007acc;
      color: white;
      border-radius: 10px 10px 0 0;
      padding: 15px;
    }

    .form-control {
      border: 1px solid #b3e0ff;
      border-radius: 6px;
    }

    .form-control:focus {
      border-color: #3399ff;
      box-shadow: 0 0 5px #99ccff;
    }

    .btn-primary {
      background-color: #3399ff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #007acc;
    }

    .btn-danger {
      background-color: #ff6666;
      border: none;
    }

    .btn-danger:hover {
      background-color: #cc0000;
    }
  </style>

</head>

<body>

  <div class="content-page">
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-md-6">

          <div class="card">
            <div class="card-header">
              <h4 class="card-title text-lg-center text-orange">Feedback Form</h4>
            </div>

            <div class="card-body">

              <form action="" method="POST">

                <div class="form-group">
                  <label>Name *</label>
                  <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                </div>

                <div class="form-group">
                  <label>Email *</label>
                  <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                </div>

                <div class="form-group">
                  <label>Contact No *</label>
                  <input type="text" name="contact" class="form-control" placeholder="Enter Contact Number" required>
                </div>

                <div class="form-group">
                  <label>Message *</label>
                  <textarea name="message" class="form-control" rows="4" placeholder="Write your feedback here..."
                    required></textarea>
                </div>

                <button type="submit" class="btn btn-primary mr-2" name="btnadd">Submit Feedback</button>
                <button type="reset" class="btn btn-danger">Reset</button>

              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <?php include("footer.php") ?>
  <?php include("script.php") ?>

</body>

</html>