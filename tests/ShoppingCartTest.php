<?php
use PHPUnit\Framework\TestCase;
require './src/ShoppingCart.php';
class ShoppingCartTest extends TestCase {
    private $cart;

    // I got this line from ai because assigning throw an error in the line above.
    protected function setUp(): void {
        $this->cart = new ShoppingCart();
    }

    public function test_add_item(){
        
        $this->assertEquals(1 ,$this->cart->add_item('Phone',3500));
        $this->assertEquals(2 ,$this->cart->add_item('tablet',7500));
        $this->assertEquals(3 ,$this->cart->add_item('PC',4500));

        // let's check adding an item with a negative value price
        $this->assertEquals(3 ,$this->cart->add_item('PC',-4500));
        
        $this->assertEquals(4 ,$this->cart->add_item('LapTop',9500));
    }

    public function test_remove_item(){
        // let's add 2 items first
        $this->cart->add_item('Phone',3500);
        $this->cart->add_item('tablet',7500);

        // let's remove an item which doesn't exist in the shopping cart list
        $this->assertEquals(2 ,$this->cart->remove_item('PC'));

        // then let's  check their delete function 1 by 1
        $this->assertEquals(1 ,$this->cart->remove_item('Phone'));
        $this->assertEquals(0 ,$this->cart->remove_item('tablet'));
    }

    public function test_calculate_total_price(){

        // let's run it when initially there isn't any items in the shopping cart. (the total must be 0)
        $this->assertEquals(0, $this->cart->calculate_total_price());

        // let's add some items first
        $this->cart->add_item('Phone',3500);
        $this->cart->add_item('tablet',7500);

        // then check their total price.
        $this->assertEquals(11000, $this->cart->calculate_total_price());
    }
}
?>