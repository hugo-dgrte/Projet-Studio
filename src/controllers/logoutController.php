<?php

$_SESSION = [];
session_destroy();

redirectTo('/login');
