--TEST--
SCCP 044: Additional ASSIGN_OBJ safety checks for polymorphism and references
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.optimization_level=-1
--FILE--
<?php

#[AllowDynamicProperties]
class Base {}

#[AllowDynamicProperties]
class HookedChild extends Base {
    public $prop { get => 43; set => $value; }
}

#[AllowDynamicProperties]
class PlainChild extends Base {
    public $prop;
}

class RefTarget {
    public object $x;
}

#[AllowDynamicProperties]
class RefHost {}

function poly_loop(bool $b) {
    $o = $b ? new HookedChild : new PlainChild;
    $o->prop = 42;
    return $o->prop;
}

function typed_ref_alias() {
    $target = new RefTarget;
    $target->x = new stdClass;

    $host = new RefHost;
    $host->prop =& $target->x;
    $host->prop = 42;
    return $host->prop;
}

var_dump(poly_loop(true));
var_dump(poly_loop(false));

try {
    var_dump(typed_ref_alias());
} catch (Throwable $e) {
    echo get_class($e), "\n";
}

?>
--EXPECT--
int(43)
int(42)
TypeError
