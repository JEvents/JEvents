<?php
$version                                            = "3.7.3";
$date                                               = "2026-12-01";
$extension                                          = "package_jevents";
$changelog[$extension][$version]                    = array();
$changelog[$extension][$version]["date"]            = $date;
$changelog[$extension][$version]["features"]        = array();

$changelog[$extension][$version]["bugfixes"]        = array();
$changelog[$extension][$version]["bugfixes"][]      = "Datamodel missing $icalrows PHP notice";
$changelog[$extension][$version]["bugfixes"][]      = "Fix for asset table loading when fixing orphan categories";