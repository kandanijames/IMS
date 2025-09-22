<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all customers (newest first)
     * @return array
     */
    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get('customers')->result_array();
    }

    /**
     * Get a single customer by ID
     * @param int $id
     * @return array|null
     */
    public function get($id) {
        return $this->db->get_where('customers', ['id' => $id])->row_array();
    }

    /**
     * Insert a new customer
     * @param array $data
     * @return array ['success' => bool, 'message' => string, 'id' => int|null]
     */
    public function insert($data){
        // Trim inputs
        $data['name'] = isset($data['name']) ? trim($data['name']) : '';
        $data['email'] = isset($data['email']) ? trim($data['email']) : null;
        $data['phone'] = isset($data['phone']) ? trim($data['phone']) : null;
        $data['address'] = isset($data['address']) ? trim($data['address']) : null;

        // Validate required fields
        if (empty($data['name'])) {
            return ['success' => false, 'message' => 'Customer name is required', 'id' => null];
        }

        // Optional: Validate email format
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format', 'id' => null];
        }

        // Insert into DB
        $this->db->insert('customers', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            return ['success' => true, 'message' => 'Customer added successfully', 'id' => $insert_id];
        } else {
            return ['success' => false, 'message' => 'Failed to add customer', 'id' => null];
        }
    }

    /**
     * Update existing customer
     * @param int $id
     * @param array $data
     * @return array ['success' => bool, 'message' => string]
     */
    public function update($id, $data) {
        // Trim inputs
        if (isset($data['name'])) $data['name'] = trim($data['name']);
        if (isset($data['email'])) $data['email'] = trim($data['email']);
        if (isset($data['phone'])) $data['phone'] = trim($data['phone']);
        if (isset($data['address'])) $data['address'] = trim($data['address']);

        // Validate name if provided
        if (isset($data['name']) && empty($data['name'])) {
            return ['success' => false, 'message' => 'Customer name cannot be empty'];
        }

        // Optional: Validate email format
        if (isset($data['email']) && !empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }

        $this->db->update('customers', $data, ['id' => $id]);
        $affected = $this->db->affected_rows();

        if ($affected) {
            return ['success' => true, 'message' => 'Customer updated successfully'];
        } else {
            return ['success' => false, 'message' => 'No changes made or customer not found'];
        }
    }

    /**
     * Delete a customer
     * @param int $id
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete($id) {
        // Optional: Check if customer exists
        $customer = $this->get($id);
        if (!$customer) {
            return ['success' => false, 'message' => 'Customer not found'];
        }

        $this->db->delete('customers', ['id' => $id]);
        $affected = $this->db->affected_rows();

        if ($affected) {
            return ['success' => true, 'message' => 'Customer deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete customer'];
        }
    }

}
