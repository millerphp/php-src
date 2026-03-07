--TEST--
SCCP 045: Additional object assignment edge cases around hooks and references
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.optimization_level=-1
--FILE--
<?php

#[AllowDynamicProperties]
class A {}

#[AllowDynamicProperties]
class B extends A {}

#[AllowDynamicProperties]
class HookedDeep extends B {
    public $prop { get => 43; set => $value; }
}

class RefTarget {
    public object $x;
}

#[AllowDynamicProperties]
class RefHost {}

#[AllowDynamicProperties]
class HookedOp {
    public $prop { get => 43; set => $value; }
}

function deep_inheritance(A $obj) {
    $obj->prop = 42;
    return $obj->prop;
}

function multi_ref_flow(bool $b) {
    $t = new RefTarget;
    $t->x = new stdClass;

    $h = new RefHost;
    $h->p =& $t->x;
    if ($b) {
        $h->q = 1;
        $h->p =& $t->x;
    }
    $h->p = 42;
    return $h->p;
}

function &get_ref(RefTarget $t) {
    return $t->x;
}

function cross_function_ref() {
    $t = new RefTarget;
    $t->x = new stdClass;

    $h = new RefHost;
    $h->p =& get_ref($t);
    $h->p = 42;
    return $h->p;
}

function hooked_assign_obj_op() {
    $o = new HookedOp;
    $o->prop += 1;
    return $o->prop;
}

var_dump(deep_inheritance(new HookedDeep));
var_dump(hooked_assign_obj_op());

foreach ([true, false] as $b) {
    try {
        var_dump(multi_ref_flow($b));
    } catch (Throwable $e) {
        echo get_class($e), "\n";
    }
}

try {
    var_dump(cross_function_ref());
} catch (Throwable $e) {
    echo get_class($e), "\n";
}

?>
--EXPECT--
int(43)
int(43)
TypeError
TypeError
TypeError
