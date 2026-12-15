<?php
declare(strict_types=1);

requirePost('/admin');
Eshop::logOut();
redirect('/enter.php');
