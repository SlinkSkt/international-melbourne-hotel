<?php
session_start();
session_unset(); //clears all the data stored in the current session
session_destroy();
header("Location:index.php");
exit(0);
