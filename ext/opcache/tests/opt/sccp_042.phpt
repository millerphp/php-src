--TEST--
SCCP 042: Unsound SCCP for partial objects with hooks (GH-21231)
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.optimization_level=-1
--FILE--
<?php

#[AllowDynamicProperties]
class Foo {
    public $prop { get => 43; set => $value; }
}

#[AllowDynamicProperties]
class Bar {
    public $prop;
}

function test_hooks() {
    $obj = new Foo;
    $obj->prop = 42;
    return $obj->prop;
}

function test_no_hooks() {
    $obj = new Bar;
    $obj->prop = 42;
    return $obj->prop;
}

var_dump(test_hooks());
var_dump(test_no_hooks());

?>
--EXPECT--
int(43)
int(42)
