<?php
// actions/submit-form.php

$name  = $_POST['name']  ?? '';
$email = $_POST['email'] ?? '';

// Very basic sanitization for demo purposes
$name  = htmlspecialchars($name);
$email = htmlspecialchars($email);
?>

<div class="toast-container position-fixed top-0 end-0 p-3">
  <div class="toast show align-items-center text-bg-success border-0">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo "Record for <strong>$name</strong> with email of <strong>$email</strong> created!"; ?>
      </div>
      <button
        type="button"
        class="btn-close btn-close-white me-2 m-auto"
        data-bs-dismiss="toast"
      ></button>
    </div>
  </div>
</div>

<h2>Form Submitted</h2>
<p>The record has been successfully created.</p>

<button
  class="btn btn-secondary"
  hx-get="/partials/form.html"
  hx-target="#page-content"
  hx-swap="innerHTML"
>
  Create Another
</button>
