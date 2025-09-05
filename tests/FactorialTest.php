<?php
use PHPUnit\Framework\TestCase;
require './src/Factorial.php';

class FactorialTest extends TestCase {
    public $fact;

    public function setUp(): void {
        $this->fact = new Factorial();
    }
    public function testFactorial() {
        $this->assertEquals(120, $this->fact->get_factorial(5));
        $this->assertEquals(1, $this->fact->get_factorial(0));
        $this->assertEquals(1, $this->fact->get_factorial(1));
        $this->assertEquals(2, $this->fact->get_factorial(2));
        $this->assertEquals(6, $this->fact->get_factorial(3));
        $this->assertNull( $this->fact->get_factorial(-4));
        $this->assertNull( $this->fact->get_factorial('abc'));
        $this->assertNull( $this->fact->get_factorial(1.4));
    }
}
?>