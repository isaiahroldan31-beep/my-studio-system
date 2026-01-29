<?php
session_start();

// Include database connection
require_once '../db.php';

// Initialize variables
$errors = [];
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;
$data = $_SESSION['register_data'] ?? [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'back') {
        $step = max(1, $step - 1);
    } elseif ($action === 'next') {
        if ($step === 1) {
            // Step 1 validation
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (strlen($username) < 10) {
                $errors['username'] = 'Username must be at least 10 characters.';
            }
            if (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters.';
            }
            if ($password !== $confirm_password) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }

            if (empty($errors)) {
                $data['username'] = $username;
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
                $_SESSION['register_data'] = $data;
                $step = 2;
            }
        } elseif ($step === 2) {
            // Step 2 validation
            $full_name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $contact = trim($_POST['contact'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $gender = $_POST['gender'] ?? '';

            if (empty($full_name)) {
                $errors['full_name'] = 'Full name is required.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@gmail.com')) {
                $errors['email'] = 'Please enter a valid Gmail address.';
            }
            if (!preg_match('/^09\d{9}$/', $contact)) {
                $errors['contact'] = 'Contact number must start with 09 and be 11 digits.';
            }
            if (empty($address)) {
                $errors['address'] = 'Address is required.';
            }
            if (empty($gender)) {
                $errors['gender'] = 'Please select a gender.';
            }

            // Handle file upload
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
                if (in_array($_FILES['profile_pic']['type'], $allowed_types)) {
                    $upload_dir = 'uploads/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    $file_name = uniqid() . '_' . basename($_FILES['profile_pic']['name']);
                    $file_path = $upload_dir . $file_name;
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $file_path)) {
                        $data['profile_pic'] = $file_path;
                    } else {
                        $errors['profile_pic'] = 'Failed to upload image.';
                    }
                } else {
                    $errors['profile_pic'] = 'Only JPG, PNG, JPEG files are allowed.';
                }
            }

            if (empty($errors)) {
                $data['full_name'] = $full_name;
                $data['email'] = $email;
                $data['contact'] = $contact;
                $data['address'] = $address;
                $data['gender'] = $gender;
                $_SESSION['register_data'] = $data;
                $step = 3;
            }
        }
    } elseif ($action === 'create') {
        // Step 3: Create account
        // Check for duplicates
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$data['username'], $data['email']]);
        if ($stmt->fetch()) {
            $errors['general'] = 'Username or email already exists.';
        } else {
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, email, contact, address, gender, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['username'],
                $data['password'],
                $data['full_name'],
                $data['email'],
                $data['contact'],
                $data['address'],
                $data['gender'],
                $data['profile_pic'] ?? null
            ]);
            // Success
            unset($_SESSION['register_data']);
            header('Location: login.php?success=1');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 600px;
        }
        .stepper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }
        .step::after {
            content: '';
            position: absolute;
            top: 15px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e9ecef;
            z-index: 1;
        }
        .step:last-child::after {
            display: none;
        }
        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
            z-index: 2;
        }
        .step.active .step-circle {
            background: #007bff;
            color: white;
        }
        .step.completed .step-circle {
            background: #28a745;
            color: white;
        }
        .step.completed::after {
            background: #28a745;
        }
        .form-step {
            display: none;
        }
        .form-step.active {
            display: block;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .error {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn:disabled {
            background: #e9ecef;
            color: #6c757d;
            cursor: not-allowed;
        }
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }
        .upload-box {
            border: 2px dashed #ced4da;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            border-radius: 4px;
            position: relative;
        }
        .upload-box:hover {
            border-color: #007bff;
        }
        .preview {
            max-width: 100px;
            max-height: 100px;
            margin-top: 1rem;
        }
        .review-item {
            margin-bottom: 1rem;
        }
        .review-item strong {
            display: inline-block;
            width: 150px;
        }
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            .stepper {
                flex-direction: column;
                align-items: center;
            }
            .step {
                margin-bottom: 1rem;
            }
            .step::after {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="stepper">
            <div class="step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>">
                <div class="step-circle">1</div>
                <div>Account</div>
            </div>
            <div class="step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>">
                <div class="step-circle">2</div>
                <div>Personal</div>
            </div>
            <div class="step <?php echo $step >= 3 ? 'active' : ''; ?>">
                <div class="step-circle">3</div>
                <div>Review</div>
            </div>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="error"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="step" value="<?php echo $step; ?>">

            <!-- Step 1: Account Credentials -->
            <div class="form-step <?php echo $step === 1 ? 'active' : ''; ?>">
                <h2>Account Credentials</h2>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($data['username'] ?? ''); ?>" required>
                    <div class="error"><?php echo $errors['username'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <div class="error"><?php echo $errors['password'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <div class="error"><?php echo $errors['confirm_password'] ?? ''; ?></div>
                </div>
                <div class="button-group">
                    <button type="submit" name="action" value="next" class="btn btn-primary">Next</button>
                </div>
            </div>

            <!-- Step 2: Personal Information -->
            <div class="form-step <?php echo $step === 2 ? 'active' : ''; ?>">
                <h2>Personal Information</h2>
                <div class="form-group">
                    <label for="profile_pic">Profile Picture</label>
                    <input type="file" id="profile_pic" name="profile_pic" accept="image/*">
                    <div class="error"><?php echo $errors['profile_pic'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($data['full_name'] ?? ''); ?>" required>
                    <div class="error"><?php echo $errors['full_name'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>" required>
                    <div class="error"><?php echo $errors['email'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($data['contact'] ?? ''); ?>" required>
                    <div class="error"><?php echo $errors['contact'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" required><?php echo htmlspecialchars($data['address'] ?? ''); ?></textarea>
                    <div class="error"><?php echo $errors['address'] ?? ''; ?></div>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo ($data['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($data['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($data['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                    <div class="error"><?php echo $errors['gender'] ?? ''; ?></div>
                </div>
                <div class="button-group">
                    <button type="submit" name="action" value="back" class="btn btn-secondary">Back</button>
                    <button type="submit" name="action" value="next" class="btn btn-primary">Next</button>
                </div>
            </div>

            <!-- Step 3: Review & Create Account -->
            <div class="form-step <?php echo $step === 3 ? 'active' : ''; ?>">
                <h2>Review & Create Account</h2>
                <div class="review-item">
                    <strong>Username:</strong> <?php echo htmlspecialchars($data['username'] ?? ''); ?>
                </div>
                <div class="review-item">
                    <strong>Password:</strong> ********
                </div>
                <div class="review-item">
                    <strong>Profile Picture:</strong>
                    <?php if (!empty($data['profile_pic'])): ?>
                        <img src="<?php echo htmlspecialchars($data['profile_pic']); ?>" alt="Profile Picture" class="preview">
                    <?php else: ?>
                        No image uploaded
                    <?php endif; ?>
                </div>
                <div class="review-item">
                    <strong>Full Name:</strong> <?php echo htmlspecialchars($data['full_name'] ?? ''); ?>
                </div>
                <div class="review-item">
                    <strong>Email:</strong> <?php echo htmlspecialchars($data['email'] ?? ''); ?>
                </div>
                <div class="review-item">
                    <strong>Contact:</strong> <?php echo htmlspecialchars($data['contact'] ?? ''); ?>
                </div>
                <div class="review-item">
                    <strong>Address:</strong> <?php echo htmlspecialchars($data['address'] ?? ''); ?>
                </div>
                <div class="review-item">
                    <strong>Gender:</strong> <?php echo htmlspecialchars($data['gender'] ?? ''); ?>
                </div>
                <div class="button-group">
                    <button type="submit" name="action" value="back" class="btn btn-secondary">Back</button>
                    <button type="submit" name="action" value="create" class="btn btn-primary">Create Account</button>
                </div>
            </div>
        </form>
    </div>


</body>
</html>
