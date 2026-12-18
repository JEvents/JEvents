<?php
$version                                            = "3.7.5";
$date                                               = "2026-12-18";
$extension                                          = "package_jevents";
$changelog[$extension][$version]                    = array();
$changelog[$extension][$version]["date"]            = $date;
$changelog[$extension][$version]["features"]        = array();

$changelog[$extension][$version]["bugfixes"]        = array();
$changelog[$extension][$version]["bugfixes"][]      = "Fix missing left column in categories view in JEvents";
$changelog[$extension][$version]["bugfixes"][]      = "Catch problem in use of {{LOCATION}} in managed locations where custom fields are displayed in list views";
