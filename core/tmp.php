<?php

require_once "grab_globals.inc.php";
include "functions.inc";
include "config.inc.php";
include "dbsys.inc";
include "fu_auth.inc";
$aut = getAuthorised();

print_header(array($title_scots, 'Core', 'Empty tmp'), '', $aut[1]);

switch ($aut[0]) {
    case 1: //admin
        $empty = get_form_var('empty', 'int');
        echo "<h2>Empty tmp</h2>\n<a href='tmp.php?empty=1'>Empty (*.pdf, *.tex, *.aux, *.log, *.txt, *.csv)</a>\n";
        if (isset($empty)) {
            // Define the folder to clean
            // (keep trailing slashes)
            $tl = array('pdf', 'tex', 'aux', 'log', 'txt', 'csv');

            $captchaFolder = '/home/iap/public_html/tmp/';
            // Here you can define after how many
            // minutes the files should get deleted
            $expire_time = 60;
            $now = time();

            for ($i = 0; $tl[$i]; $i++) {
                // Filetypes to check (you can also use *.*)
                $fileTypes = '*.' . $tl[$i];

                // Find all files of the given file type
                foreach (glob($captchaFolder . $fileTypes) as $Filename) {

                    // Calculate file age in seconds
                    $FileAge = $now - filectime($Filename);

                    // Is the file older than the given time span?
                    if ($FileAge > ($expire_time * 60)) {

                        // Now do something with the olders files...
                        // print "The file $Filename is older than $expire_time minutes\n";
                        // For example deleting files:
                        unlink($Filename);
                    }
                }
                echo "<p><font color='blue'>*." . $tl[$i] . " older than $expire_time minutes deleted!</font></p>";
            }
        }
        break;
    default:
        echo "<h2>Access denied!</h2>";
}
print_footer();
?>