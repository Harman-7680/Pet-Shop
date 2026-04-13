<?php
include ('../database/connectivity.php');
session_start();
session_destroy();
?>
<script>
alert("See You Later......");
window.location.href = '../index.php';
</script>
<?php
?>