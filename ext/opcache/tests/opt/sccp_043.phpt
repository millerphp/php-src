--TEST--
SCCP 043: ASSIGN_OBJ behavior matrix for hooks and subclass edges
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.optimization_level=-1
--FILE--
<?php

#[AllowDynamicProperties]
class Hooked {
    public $prop { get => 43; set => $value; }
}

#[AllowDynamicProperties]
class Plain {
    public $prop;
}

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

class TypedChild extends Base {
    public int $prop;
}

function exact_hooked() {
    $obj = new Hooked;
    $obj->prop = 42;
    return $obj->prop;
}

function exact_plain() {
    $obj = new Plain;
    $obj->prop = 42;
    return $obj->prop;
}

function poly_assign(Base $obj) {
    $obj->prop = 42;
    return $obj->prop;
}

function poly_typed(Base $obj) {
    $obj->prop = "x";
    return $obj->prop;
}

var_dump(exact_hooked());
var_dump(exact_plain());
var_dump(poly_assign(new HookedChild));
var_dump(poly_assign(new PlainChild));

try {
    var_dump(poly_typed(new TypedChild));
} catch (Throwable $e) {
    echo get_class($e), "\n";
}

?>
--EXPECT--
int(43)
int(42)
int(43)
int(42)
TypeError
