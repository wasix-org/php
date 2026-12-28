<?php

function test_connect_timeout()
{
    // TEST-NET-1 is never routed: either nothing answers and the timeout has to end the
    // connect, or the network rejects it at once.
    $start = microtime(true);
    $socket = @fsockopen("192.0.2.1", 80, $errno, $errstr, 1);
    $elapsed = microtime(true) - $start;

    if ($socket !== false) {
        throw new Exception("Connected to an unroutable address", 1);
    }
    if ($elapsed > 5) {
        throw new Exception("fsockopen ignored its 1s timeout and took " . round($elapsed, 1) . "s", 1);
    }
}
