<?php
session_start();
require_once "config/config.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name']);
    $class = $_POST['class'];
    $prn = trim($_POST['prn']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST["dob"];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (
        empty($full_name) || empty($class) || empty($prn) ||
        empty($mobile) || empty($email) || empty($gender) ||
        empty($password) || empty($confirm)
    ) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM student WHERE prn = ? OR email = ? OR mobile = ?"
        );
        $check->bind_param("sss", $prn, $email, $mobile);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email or Mobile or PRN already registered.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO student
                (full_name, class, prn, email, mobile, gender, dob, address, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssssss",
                $full_name,
                $class,
                $prn,
                $email,
                $mobile,
                $gender,
                $dob,
                $address,
                $hashed_password
            );

            if ($stmt->execute()) {
                $success = "Registration successful. You can login now.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registration</title>
  <link rel="stylesheet" href="rec/register.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>
<body>
  <div class="reg-form" aria-label="Student Registration">
    <h3>Student Registration</h3>
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= $error ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?= $success ?>
    </div>
<?php endif; ?>
    <form method="post" action="register.php">
      <div class="form-check">
        <label class="label" for="full_name">Full Name</label>
        <input id="full_name" name="full_name" type="text" placeholder="Full Name" required />
      </div>

      <div class="form-check two-col">
        <div>
          <label class="label" for="class">Class</label>
          <select id="class" name="class" required>
            <option value="">Select Class</option>
            <option value="10th">10th</option>
            <option value="11th">11th</option>
            <option value="12th">12th</option>
            <option value="firstyear">First year</option>
            <option value="secondyear">Second year</option>
          </select>
        </div>

        <div>
          <label class="label" for="prn">PRN Number</label>
          <input id="prn" name="prn" type="text" placeholder="PRN Number" required />
        </div>
      </div>

      <div class="form-check">
        <label class="label" for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="Email Address" required />
      </div>

      <div class="form-check">
        <label class="label" for="mobile">Mobile Number</label>
        <input id="mobile" name="mobile" type="text" placeholder="Mobile Number" required />
      </div>

      <div class="form-check two-col">
        <div>
          <span class="label" id="gender-label">Gender</span>
          <div class="div" aria-labelledby="gender-label" role="group" class="gender-group">
            <input id="gender-female" name="gender" type="radio" value="female" />
            <label for="gender-female">Female</label>

            <input id="gender-male" name="gender" type="radio" value="male" />
            <label for="gender-male">Male</label>

            <input id="gender-nsa" name="gender" type="radio" value="unspecified" />
            <label for="gender-nsa">Prefer not to say</label>
          </div>
        </div>
        <div>
          <label class="label" for="dob">Date of Birth</label>
          <input id="dob" name="dob" type="date" required />
        </div>
      </div>

      <div class="form-check">
        <label class="label" for="address">Address</label>
        <textarea id="address" name="address" placeholder="Address"></textarea>
      </div>

      <div class="form-check two-col">
        <div>
          <label class="label" for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="Password" required />
        </div>
        <div>
          <label class="label" for="confirm_password">Confirm Password</label>
          <input id="confirm_password" name="confirm_password" type="password" placeholder="Confirm Password" required />
        </div>
      </div>

      <div class="reg-submit">
        <button type="submit" class="btn">Register</button>
      </div>

\       <p class="login-link">Already registered? <a href="index.php">Login</a> here</p>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>