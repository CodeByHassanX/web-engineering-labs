<?php

include "db.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM form WHERE id=$id");

echo "Deleted successfully";

?>