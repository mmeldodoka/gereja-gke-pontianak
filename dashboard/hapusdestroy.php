<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
   <?php
   session_start();
   session_destroy();
  header("Location: /dashboard/login/login.php");
  exit();

   ?>
</body>
</html>
