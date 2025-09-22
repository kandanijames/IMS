<?php
class Order_item_model extends CI_Model
{
    protected $table = 'order_items';

    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
