<?php
// signup.php
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $department = $conn->real_escape_string($_POST['department']);
    $year_of_study = $conn->real_escape_string($_POST['year_of_study']);
    $password = md5($_POST['password']);
    
    // Check if email exists
    $check = $conn->query("SELECT user_id FROM users WHERE email = '$email' OR student_id = '$student_id'");
    
    if ($check->num_rows > 0) {
        $error = "Email or Student ID already exists!";
    } else {
        $sql = "INSERT INTO users (full_name, email, password, student_id, phone, department, year_of_study)
                VALUES ('$full_name', '$email', '$password', '$student_id', '$phone', '$department', '$year_of_study')";
        
        if ($conn->query($sql)) {
            $success = "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            $error = "Registration failed: " . $conn->error;
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-user-plus"></i> Student Registration</h4>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="signupForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required 
                                   onblur="checkEmail(this)">
                            <div id="emailFeedback" class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Student ID</label>
                            <input type="text" class="form-control" id="student_id" name="student_id" required
                                   onblur="checkStudentId(this)">
                            <div id="studentIdFeedback" class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <select class="form-control" id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Business">Business</option>
                                <option value="Arts">Arts</option>
                                <option value="Sciences">Sciences</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="year_of_study" class="form-label">Year of Study</label>
                            <select class="form-control" id="year_of_study" name="year_of_study" required>
                                <option value="">Select Year</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                                <option value="5">Graduate</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required 
                                   onkeyup="checkPasswordStrength(this)">
                            <div class="progress mt-2">
                                <div id="passwordStrength" class="progress-bar" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" required 
                                   onkeyup="checkPasswordMatch()">
                            <div id="passwordMatch" class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Check email availability using AJAX
function checkEmail(input) {
    var email = input.value;
    var xhr = new XMLHttpRequest();
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            if (xhr.responseText == 'exists') {
                input.classList.add('is-invalid');
                document.getElementById('emailFeedback').innerHTML = 'Email already exists';
            } else {
                input.classList.remove('is-invalid');
            }
        }
    };
    
    xhr.open('GET', 'ajax/check_email.php?email=' + email, true);
    xhr.send();
}

// Check Student ID availability
function checkStudentId(input) {
    var studentId = input.value;
    var xhr = new XMLHttpRequest();
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            if (xhr.responseText == 'exists') {
                input.classList.add('is-invalid');
                document.getElementById('studentIdFeedback').innerHTML = 'Student ID already exists';
            } else {
                input.classList.remove('is-invalid');
            }
        }
    };
    
    xhr.open('GET', 'ajax/check_studentid.php?student_id=' + studentId, true);
    xhr.send();
}

// Password strength checker
function checkPasswordStrength(input) {
    var password = input.value;
    var strength = 0;
    
    if (password.match(/[a-z]+/)) strength += 25;
    if (password.match(/[A-Z]+/)) strength += 25;
    if (password.match(/[0-9]+/)) strength += 25;
    if (password.match(/[$@#&!]+/)) strength += 25;
    if (password.length < 8) strength = Math.min(strength, 50);
    
    var strengthBar = document.getElementById('passwordStrength');
    strengthBar.style.width = strength + '%';
    
    if (strength < 50) {
        strengthBar.className = 'progress-bar bg-danger';
    } else if (strength < 75) {
        strengthBar.className = 'progress-bar bg-warning';
    } else {
        strengthBar.className = 'progress-bar bg-success';
    }
}

// Check if passwords match
function checkPasswordMatch() {
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('confirm_password').value;
    
    if (password != confirm) {
        document.getElementById('confirm_password').classList.add('is-invalid');
        document.getElementById('passwordMatch').innerHTML = 'Passwords do not match';
    } else {
        document.getElementById('confirm_password').classList.remove('is-invalid');
    }
}
</script>

<?php include 'includes/footer.php'; ?>