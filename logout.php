<?php
session_start();
session_unset();
session_destroy();
?>
<script>
    alert("logout successfully!");
    window.open("index.php","_self");
</script>
