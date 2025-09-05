<?php

class ShoppingCart
{
    public $items = [];
    private $counter = 0;

    public function __construct(){}

    public function add_item($item_title, $item_price)
    {
        if (is_numeric($item_price) && $item_price > 0) {
            $item = [];

            $item["title"] = $item_title;
            $item["price"] = $item_price;

            $this->items[] = $item;
            $this->counter++;
        }
        return $this->counter;
    }

    public function remove_item($item_title)
    {
        // we have to check first if the items list in the shopping cart is empty
        if (count($this->items) > 0) {
            // as an edge case the user might remove a not found item, so we have to check if it's found or not
            foreach ($this->items as $key => $item) {
                if ($item["title"] == $item_title) {
                    unset($this->items[$key]);
                    $this->counter--;
                    break;
                }
            }
        }
        return $this->counter;
    }

    public function calculate_total_price()
    {
        $total = 0;
        // we have to check first if the items list in the shopping cart is empty
        if (count($this->items) > 0) {
            foreach ($this->items as $item) {
                $total += $item['price'];
            }
        }
        return $total;
    }
}

?>