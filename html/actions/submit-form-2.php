<?php
// actions/submit-form.php

$name  = $_POST['name']  ?? '';
$email = $_POST['email'] ?? '';

$name  = htmlspecialchars($name);
$email = htmlspecialchars($email);

$toastId = 'toast_' . uniqid();
?>

<div id="<?php echo $toastId; ?>" class="toast show text-bg-success border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
  <div class="d-flex">
    <div class="toast-body">
      <?php echo "Record for <strong>$name</strong> with email of <strong>$email</strong> created!"; ?>
    </div>
    <button
      type="button"
      class="btn-close btn-close-white me-2 m-auto"
      data-bs-dismiss="toast"
      aria-label="Close"
    ></button>
  </div>
</div>
